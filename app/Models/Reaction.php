<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reaction extends Model
{
    protected $table = 'xf_reaction';
    protected $primaryKey = 'reaction_id';
    public $timestamps = false;

    protected $fillable = [
        'text_color',
        'display_order',
        'reaction_score',
        'active',
        'image_url',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('active', 1)->orderBy('display_order');
    }

    // Default reaction icons (Font Awesome)
    public static function getIcon($reactionId)
    {
        $icons = [
            1 => ['icon' => 'fa-thumbs-up', 'color' => '#4a90d9', 'name' => 'Like'],
            2 => ['icon' => 'fa-heart', 'color' => '#e74c3c', 'name' => 'Love'],
            3 => ['icon' => 'fa-face-laugh-squint', 'color' => '#f1c40f', 'name' => 'Haha'],
            4 => ['icon' => 'fa-face-surprise', 'color' => '#f39c12', 'name' => 'Wow'],
            5 => ['icon' => 'fa-face-sad-tear', 'color' => '#9b59b6', 'name' => 'Sad'],
            6 => ['icon' => 'fa-face-angry', 'color' => '#e74c3c', 'name' => 'Angry'],
        ];
        return $icons[$reactionId] ?? ['icon' => 'fa-thumbs-up', 'color' => '#4a90d9', 'name' => 'Like'];
    }
}
