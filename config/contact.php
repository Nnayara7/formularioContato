<?php

return [

    // Where new contact messages are emailed.
    'recipient' => env('CONTACT_RECIPIENT'),

    // Attachment rules.
    'attachment' => [
        'max_kilobytes' => 500,
        'mimes' => ['pdf', 'doc', 'docx', 'txt', 'odt'],
        'disk' => env('CONTACT_ATTACHMENT_DISK', 'local'),
        'directory' => 'contact-attachments',
    ],

];
