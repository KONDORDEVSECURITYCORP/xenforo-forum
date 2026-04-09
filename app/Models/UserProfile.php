<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $table = 'xf_user_profile';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'dob_day',
        'dob_month',
        'dob_year',
        'signature',
        'website',
        'location',
        'about',
        'banner_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function getBirthdayAttribute()
    {
        if ($this->dob_day && $this->dob_month) {
            $year = $this->dob_year ?: date('Y');
            return date('F j', mktime(0, 0, 0, $this->dob_month, $this->dob_day, $year));
        }
        return null;
    }

    public function getAgeAttribute()
    {
        if ($this->dob_year && $this->dob_month && $this->dob_day) {
            $birthDate = mktime(0, 0, 0, $this->dob_month, $this->dob_day, $this->dob_year);
            return floor((time() - $birthDate) / 31536000);
        }
        return null;
    }
}
