<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserGroup extends Model
{
    protected $table = 'xf_user_group';
    protected $primaryKey = 'user_group_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'display_style_priority',
        'username_css',
        'user_title',
        'banner_css_class',
        'banner_text',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'user_group_id', 'user_group_id');
    }
}
