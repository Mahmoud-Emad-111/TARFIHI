<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConversationAttachments extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    protected $casts = [
        'id'              => 'integer',
        'conversation_id' => 'integer',
        'attachment'      => 'string',
        'attachment_info' => 'object',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];
}
