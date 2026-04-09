<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationMessage extends Model
{
    protected $table = 'xf_conversation_message';
    protected $primaryKey = 'message_id';
    public $timestamps = false;

    protected $fillable = [
        'conversation_id',
        'message_date',
        'user_id',
        'username',
        'message',
        'attach_count',
    ];

    public function conversation()
    {
        return $this->belongsTo(ConversationMaster::class, 'conversation_id', 'conversation_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function getMessageDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->message_date);
    }
}
