<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserAuthenticate extends Model
{
    protected $table = 'xf_user_authenticate';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'scheme_class',
        'data',
        'remember_key',
    ];

    protected $hidden = [
        'data',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function setPassword($password)
    {
        $this->data = serialize([
            'hash' => Hash::make($password),
        ]);
        $this->scheme_class = 'XF:Core12';
    }

    public function verifyPassword($password)
    {
        $data = @unserialize($this->data);
        if (isset($data['hash'])) {
            return Hash::check($password, $data['hash']);
        }
        return false;
    }
}
