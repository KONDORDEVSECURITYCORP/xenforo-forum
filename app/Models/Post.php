<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'xf_post';
    protected $primaryKey = 'post_id';
    public $timestamps = false;

    protected $fillable = [
        'thread_id',
        'user_id',
        'username',
        'post_date',
        'message',
        'ip_id',
        'message_state',
        'attach_count',
        'position',
        'last_edit_date',
        'last_edit_user_id',
        'edit_count',
        'reaction_score',
        'type_data',
    ];

    public function thread()
    {
        return $this->belongsTo(Thread::class, 'thread_id', 'thread_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class, 'content_id', 'post_id')
            ->where('content_type', 'post');
    }

    public function reactions()
    {
        return $this->hasMany(ReactionContent::class, 'content_id', 'post_id')
            ->where('content_type', 'post');
    }

    public function editHistory()
    {
        return $this->hasMany(PostEditHistory::class, 'content_id', 'post_id')
            ->where('content_type', 'post');
    }

    // Scopes
    public function scopeVisible($query)
    {
        return $query->where('message_state', 'visible');
    }

    // Accessors
    public function getPostDateFormattedAttribute()
    {
        return date('M j, Y g:i A', $this->post_date);
    }

    public function getRelativeTimeAttribute()
    {
        $diff = time() - $this->post_date;
        if ($diff < 60) return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
        if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
        if ($diff < 604800) return floor($diff / 86400) . ' days ago';
        return date('M j, Y', $this->post_date);
    }

    public function isEdited()
    {
        return $this->edit_count > 0;
    }

    public function getLastEditFormattedAttribute()
    {
        return $this->last_edit_date > 0 ? date('M j, Y g:i A', $this->last_edit_date) : null;
    }

    public function getParsedMessageAttribute()
    {
        // Basic BBCode to HTML conversion
        $message = e($this->message);
        $message = nl2br($message);
        
        // Convert basic BBCode
        $patterns = [
            '/\[b\](.*?)\[\/b\]/is' => '<strong>$1</strong>',
            '/\[i\](.*?)\[\/i\]/is' => '<em>$1</em>',
            '/\[u\](.*?)\[\/u\]/is' => '<u>$1</u>',
            '/\[url=(.*?)\](.*?)\[\/url\]/is' => '<a href="$1" target="_blank">$2</a>',
            '/\[url\](.*?)\[\/url\]/is' => '<a href="$1" target="_blank">$1</a>',
            '/\[img\](.*?)\[\/img\]/is' => '<img src="$1" class="img-fluid">',
            '/\[quote\](.*?)\[\/quote\]/is' => '<blockquote class="blockquote border-start border-4 ps-3 my-3">$1</blockquote>',
            '/\[code\](.*?)\[\/code\]/is' => '<pre class="bg-dark text-light p-3 rounded"><code>$1</code></pre>',
        ];
        
        return preg_replace(array_keys($patterns), array_values($patterns), $message);
    }
}
