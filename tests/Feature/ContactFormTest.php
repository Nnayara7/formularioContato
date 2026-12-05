<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Mail::fake();
        config(['contact.recipient' => 'inbox@example.test']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validInput(array $overrides = []): array
    {
        return [
            'name' => 'Ana Souza',
            'email' => 'ana@example.test',
            'phone' => '(62) 99999-0000',
            'message' => 'Gostaria de um orçamento.',
            'attachment' => UploadedFile::fake()->create('proposta.pdf', 120, 'application/pdf'),
            ...$overrides,
        ];
    }

    #[Test]
    public function it_shows_the_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Fale conosco')
            ->assertSee('name="attachment"', escape: false);
    }

    #[Test]
    public function it_stores_the_message_and_the_file_and_queues_the_email(): void
    {
        $this->post('/contato', $this->validInput())
            ->assertRedirect('/')
            ->assertSessionHas('success');

        $message = ContactMessage::sole();
        $this->assertSame('Ana Souza', $message->name);
        $this->assertSame('62999990000', $message->phone);
        $this->assertSame('proposta.pdf', $message->attachment_name);
        $this->assertSame('127.0.0.1', $message->ip_address);
        Storage::disk('local')->assertExists($message->attachment_path);
        $this->assertStringStartsWith('contact-attachments/', $message->attachment_path);
        $this->assertNotSame('contact-attachments/proposta.pdf', $message->attachment_path, 'uploads get a random name');

        Mail::assertQueued(
            ContactMessageReceived::class,
            fn (ContactMessageReceived $mail) => $mail->hasTo('inbox@example.test') && $mail->contactMessage->is($message),
        );
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function phoneFormats(): array
    {
        return [
            'mobile with mask' => ['(62) 99999-0000', '62999990000'],
            'landline' => ['62 3333-4444', '6233334444'],
            'with country code' => ['+55 62 99999-0000', '62999990000'],
            'digits only' => ['11988887777', '11988887777'],
        ];
    }

    #[Test]
    #[DataProvider('phoneFormats')]
    public function it_normalises_phone_numbers(string $input, string $stored): void
    {
        $this->post('/contato', $this->validInput(['phone' => $input]))->assertSessionHasNoErrors();

        $this->assertSame($stored, ContactMessage::sole()->phone);
    }

    /**
     * @return array<string, array{string, mixed}>
     */
    public static function invalidInput(): array
    {
        return [
            'missing name' => ['name', ''],
            'blank name' => ['name', '   '],
            'name too long' => ['name', str_repeat('a', 121)],
            'bad email' => ['email', 'ana@'],
            'phone without area code' => ['phone', '99999-0000'],
            'phone too long' => ['phone', '62 99999-00001'],
            'missing message' => ['message', ''],
            'missing file' => ['attachment', null],
        ];
    }

    #[Test]
    #[DataProvider('invalidInput')]
    public function it_rejects_invalid_input(string $field, mixed $value): void
    {
        $this->from('/')
            ->post('/contato', $this->validInput([$field => $value]))
            ->assertRedirect('/')
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('contact_messages', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles());
        Mail::assertNothingQueued();
    }

    #[Test]
    public function it_shows_errors_in_portuguese(): void
    {
        $this->from('/')
            ->post('/contato', $this->validInput(['name' => '']))
            ->assertSessionHasErrors(['name' => 'O campo nome é obrigatório.']);
    }

    #[Test]
    public function it_rejects_files_of_the_wrong_type_or_size(): void
    {
        $this->post('/contato', $this->validInput([
            'attachment' => UploadedFile::fake()->create('virus.exe', 10, 'application/x-msdownload'),
        ]))->assertSessionHasErrors(['attachment' => 'O arquivo deve ser PDF, DOC, DOCX, TXT ou ODT.']);

        $this->post('/contato', $this->validInput([
            'attachment' => UploadedFile::fake()->create('big.pdf', 501, 'application/pdf'),
        ]))->assertSessionHasErrors(['attachment' => 'O arquivo deve ter no máximo 500 KB.']);
    }

    #[Test]
    public function it_removes_the_uploaded_file_when_saving_fails(): void
    {
        ContactMessage::creating(fn () => throw new RuntimeException('database is down'));

        $this->post('/contato', $this->validInput())->assertServerError();

        $this->assertEmpty(Storage::disk('local')->allFiles());
        Mail::assertNothingQueued();
    }

    #[Test]
    public function it_refuses_to_run_without_a_recipient(): void
    {
        config(['contact.recipient' => null]);

        $this->post('/contato', $this->validInput())->assertServerError();

        $this->assertDatabaseCount('contact_messages', 0);
    }

    #[Test]
    public function it_limits_each_ip_to_five_messages_a_minute(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contato', $this->validInput())->assertRedirect();
        }

        $this->post('/contato', $this->validInput())->assertTooManyRequests();
        $this->assertDatabaseCount('contact_messages', 5);
    }
}
