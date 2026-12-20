<?php

namespace App\Models;

use Database\Factories\ContactMessageReplyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['contact_message_id', 'user_id', 'body'])]
class ContactMessageReply extends Model
{
    /** @use HasFactory<ContactMessageReplyFactory> */
    use HasFactory;

    public function message(): BelongsTo
    {
        return $this->belongsTo(ContactMessage::class, 'contact_message_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
