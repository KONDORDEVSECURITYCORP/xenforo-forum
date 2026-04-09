<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationMaster extends Model
{
    protected $table = 'xf_conversation_master';
    protected $primaryKey = 'conversation_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'user_id',
        'username',
        'start_date',
        'open_invite',
        'conversation_open',
        'reply_count',
        'recipient_count',
        'first_message_id',
        'last_message_date',
        'last_message_id',
        'last_message_user_id',
        'last_message_username',
    ];

    public function starter()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function recipients()
    {
        return $this->belongsToMany(User::class, 'xf_conversation_recipient', 'conversation_id', 'user_id')
            ->withPivot('recipient_state', 'last_read_date', 'is_starred');
    }

    public function messages()
    {
        return $this->hasMany(ConversationMessage::class, 'conversation_id', 'conversation_id');
    }

    public function lastMessage()
    {
        return $this->belongsTo(ConversationMessage::class, 'last_message_id', 'message_id');
    }

    public function getStartDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->start_date);
    }

    public function getLastMessageDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->last_message_date);
    }
}
