<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Forum extends Model
{
    protected $table = 'xf_forum';
    protected $primaryKey = 'node_id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'node_id',
        'discussion_count',
        'message_count',
        'last_post_id',
        'last_post_date',
        'last_post_user_id',
        'last_post_username',
        'last_thread_id',
        'last_thread_title',
        'forum_type_id',
        'moderate_threads',
        'moderate_replies',
        'allow_posting',
    ];

    protected $casts = [
        'allow_posting' => 'boolean',
        'moderate_threads' => 'boolean',
        'moderate_replies' => 'boolean',
    ];

    public function node()
    {
        return $this->belongsTo(Node::class, 'node_id', 'node_id');
    }

    public function threads()
    {
        return $this->hasMany(Thread::class, 'node_id', 'node_id');
    }

    public function lastThread()
    {
        return $this->belongsTo(Thread::class, 'last_thread_id', 'thread_id');
    }

    public function lastPostUser()
    {
        return $this->belongsTo(User::class, 'last_post_user_id', 'user_id');
    }

    public function watchers()
    {
        return $this->belongsToMany(User::class, 'xf_forum_watch', 'node_id', 'user_id');
    }

    public function getLastPostDateFormattedAttribute()
    {
        return $this->last_post_date > 0 ? date('M j, Y g:i A', $this->last_post_date) : 'Never';
    }
}
