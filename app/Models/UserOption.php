<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserOption extends Model
{
    protected $table = 'xf_user_option';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'show_dob_year',
        'show_dob_date',
        'content_show_signature',
        'receive_admin_email',
        'email_on_conversation',
        'push_on_conversation',
        'is_discouraged',
        'creation_watch_state',
        'interaction_watch_state',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
