<?php

namespace App\Actions;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Stores a contact message with its attachment and queues the notification
 * email. Either everything is saved or nothing is: if the database write
 * fails, the uploaded file is removed.
 */
class SubmitContactMessage
{
    /**
     * @param  array{name: string, email: string, phone: string, message: string}  $data
     */
    public function handle(array $data, UploadedFile $attachment, string $ipAddress): ContactMessage
    {
        $recipient = config('contact.recipient');
        if (! is_string($recipient) || $recipient === '') {
            throw new RuntimeException('CONTACT_RECIPIENT is not configured.');
        }

        $disk = config('contact.attachment.disk');
        $path = $attachment->store(config('contact.attachment.directory'), $disk);
        if ($path === false) {
            throw new RuntimeException('Could not store the attachment.');
        }

        try {
            $message = DB::transaction(fn () => ContactMessage::create([
                ...$data,
                'attachment_path' => $path,
                'attachment_name' => $attachment->getClientOriginalName(),
                'ip_address' => $ipAddress,
            ]));
        } catch (Throwable $e) {
            Storage::disk($disk)->delete($path);
            throw $e;
        }

        Mail::to($recipient)->queue(new ContactMessageReceived($message));

        return $message;
    }
}
