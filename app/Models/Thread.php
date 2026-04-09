<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thread extends Model
{
    protected $table = 'xf_thread';
    protected $primaryKey = 'thread_id';
    public $timestamps = false;

    protected $fillable = [
        'node_id',
        'title',
        'reply_count',
        'view_count',
        'user_id',
        'username',
        'post_date',
        'sticky',
        'discussion_state',
        'discussion_open',
        'discussion_type',
        'first_post_id',
        'last_post_date',
        'last_post_id',
        'last_post_user_id',
        'last_post_username',
        'prefix_id',
        'tags',
        'custom_fields',
        'type_data',
    ];

    protected $casts = [
        'sticky' => 'boolean',
        'discussion_open' => 'boolean',
    ];

    public function forum()
    {
        return $this->belongsTo(Forum::class, 'node_id', 'node_id');
    }

    public function node()
    {
        return $this->belongsTo(Node::class, 'node_id', 'node_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'thread_id', 'thread_id');
    }

    public function firstPost()
    {
        return $this->belongsTo(Post::class, 'first_post_id', 'post_id');
    }

    public function lastPost()
    {
        return $this->belongsTo(Post::class, 'last_post_id', 'post_id');
    }

    public function lastPostUser()
    {
        return $this->belongsTo(User::class, 'last_post_user_id', 'user_id');
    }

    public function prefix()
    {
        return $this->belongsTo(ThreadPrefix::class, 'prefix_id', 'prefix_id');
    }

    public function poll()
    {
        return $this->hasOne(Poll::class, 'content_id', 'thread_id')
            ->where('content_type', 'thread');
    }

    public function watchers()
    {
        return $this->belongsToMany(User::class, 'xf_thread_watch', 'thread_id', 'user_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'xf_tag_content', 'content_id', 'tag_id')
            ->where('xf_tag_content.content_type', 'thread');
    }

    // Scopes
    public function scopeVisible($query)
    {
        return $query->where('discussion_state', 'visible');
    }

    public function scopeSticky($query)
    {
        return $query->where('sticky', 1);
    }

    public function scopeNotSticky($query)
    {
        return $query->where('sticky', 0);
    }

    // Accessors
    public function getPostDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->post_date);
    }

    public function getLastPostDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->last_post_date);
    }

    public function getRelativeTimeAttribute()
    {
        $diff = time() - $this->last_post_date;
        if ($diff < 60) return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
        if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
        if ($diff < 604800) return floor($diff / 86400) . ' days ago';
        return date('M j, Y', $this->last_post_date);
    }

    public function isOpen()
    {
        return $this->discussion_open && $this->discussion_state === 'visible';
    }
}
