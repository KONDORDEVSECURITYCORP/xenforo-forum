<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'xf_user';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'email',
        'user_group_id',
        'secondary_group_ids',
        'custom_title',
        'language_id',
        'style_id',
        'timezone',
        'visible',
        'activity_visible',
        'register_date',
        'last_activity',
        'user_state',
        'is_moderator',
        'is_admin',
        'is_staff',
        'avatar_date',
        'gravatar',
    ];

    protected $hidden = [
        'remember_token',
    ];

    protected $casts = [
        'register_date' => 'integer',
        'last_activity' => 'integer',
        'is_moderator' => 'boolean',
        'is_admin' => 'boolean',
        'is_staff' => 'boolean',
        'is_banned' => 'boolean',
        'visible' => 'boolean',
    ];

    // Relationships
    public function profile()
    {
        return $this->hasOne(UserProfile::class, 'user_id', 'user_id');
    }

    public function authenticate()
    {
        return $this->hasOne(UserAuthenticate::class, 'user_id', 'user_id');
    }

    public function userGroup()
    {
        return $this->belongsTo(UserGroup::class, 'user_group_id', 'user_group_id');
    }

    public function threads()
    {
        return $this->hasMany(Thread::class, 'user_id', 'user_id');
    }

    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'user_id');
    }

    public function conversations()
    {
        return $this->belongsToMany(ConversationMaster::class, 'xf_conversation_recipient', 'user_id', 'conversation_id');
    }

    public function alerts()
    {
        return $this->hasMany(UserAlert::class, 'alerted_user_id', 'user_id');
    }

    public function trophies()
    {
        return $this->belongsToMany(Trophy::class, 'xf_user_trophy', 'user_id', 'trophy_id')
            ->withPivot('award_date');
    }

    public function warnings()
    {
        return $this->hasMany(Warning::class, 'user_id', 'user_id');
    }

    public function reactions()
    {
        return $this->hasMany(ReactionContent::class, 'reaction_user_id', 'user_id');
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'xf_user_follow', 'user_id', 'follow_user_id');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'xf_user_follow', 'follow_user_id', 'user_id');
    }

    public function watchedThreads()
    {
        return $this->belongsToMany(Thread::class, 'xf_thread_watch', 'user_id', 'thread_id');
    }

    public function watchedForums()
    {
        return $this->belongsToMany(Forum::class, 'xf_forum_watch', 'user_id', 'node_id');
    }

    // Accessors
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar_date > 0) {
            return asset('storage/avatars/' . $this->user_id . '.jpg');
        }
        if ($this->gravatar) {
            return 'https://www.gravatar.com/avatar/' . md5(strtolower($this->email)) . '?d=identicon';
        }
        return asset('images/default-avatar.svg');
    }

    public function getRegisterDateFormattedAttribute()
    {
        return date('M j, Y', $this->register_date);
    }

    public function getLastActivityFormattedAttribute()
    {
        return $this->last_activity > 0 ? date('M j, Y g:i A', $this->last_activity) : 'Never';
    }

    public function isOnline()
    {
        return ($this->last_activity > (time() - 900)); // 15 minutes
    }
}
