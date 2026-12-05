<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Attachment;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ContactMessageReceivedTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_lets_the_team_reply_to_the_sender_and_attaches_the_file(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('contact-attachments/abc123.pdf', 'pdf bytes');

        $message = ContactMessage::create([
            'name' => 'Ana Souza',
            'email' => 'ana@example.test',
            'phone' => '62999990000',
            'message' => "Linha 1\n<script>alert(1)</script>",
            'attachment_path' => 'contact-attachments/abc123.pdf',
            'attachment_name' => 'proposta.pdf',
            'ip_address' => '203.0.113.7',
        ]);

        $mail = new ContactMessageReceived($message);

        $mail->assertHasSubject('Nova mensagem de contato: Ana Souza');
        $mail->assertHasReplyTo('ana@example.test', 'Ana Souza');
        $mail->assertHasAttachment(
            Attachment::fromStorageDisk('local', 'contact-attachments/abc123.pdf')->as('proposta.pdf'),
        );
        $mail->assertSeeInHtml('62999990000');
        $mail->assertDontSeeInHtml('<script>', escape: false);
    }
}
