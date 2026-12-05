<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A message sent through the contact form.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone Digits only, with area code.
 * @property string $message
 * @property string $attachment_path Path on the attachment disk.
 * @property string $attachment_name File name as uploaded by the sender.
 * @property string $ip_address
 */
#[Fillable(['name', 'email', 'phone', 'message', 'attachment_path', 'attachment_name', 'ip_address'])]
class ContactMessage extends Model {}
