<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPrivacy extends Model
{
    protected $table = 'xf_user_privacy';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'allow_view_profile',
        'allow_post_profile',
        'allow_send_personal_conversation',
        'allow_view_identities',
        'allow_receive_news_feed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
