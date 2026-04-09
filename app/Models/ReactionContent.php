<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReactionContent extends Model
{
    protected $table = 'xf_reaction_content';
    protected $primaryKey = 'reaction_content_id';
    public $timestamps = false;

    protected $fillable = [
        'reaction_id',
        'content_type',
        'content_id',
        'reaction_user_id',
        'reaction_date',
        'content_user_id',
        'is_counted',
    ];

    public function reaction()
    {
        return $this->belongsTo(Reaction::class, 'reaction_id', 'reaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'reaction_user_id', 'user_id');
    }

    public function contentUser()
    {
        return $this->belongsTo(User::class, 'content_user_id', 'user_id');
    }
}
