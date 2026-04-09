<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAlert extends Model
{
    protected $table = 'xf_user_alert';
    protected $primaryKey = 'alert_id';
    public $timestamps = false;

    protected $fillable = [
        'alerted_user_id',
        'user_id',
        'username',
        'content_type',
        'content_id',
        'action',
        'event_date',
        'view_date',
        'read_date',
        'extra_data',
    ];

    public function alertedUser()
    {
        return $this->belongsTo(User::class, 'alerted_user_id', 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function scopeUnread($query)
    {
        return $query->where('read_date', 0);
    }

    public function scopeUnviewed($query)
    {
        return $query->where('view_date', 0);
    }

    public function getEventDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->event_date);
    }

    public function isRead()
    {
        return $this->read_date > 0;
    }
}
