<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'xf_category';
    protected $primaryKey = 'node_id';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'node_id',
    ];

    public function node()
    {
        return $this->belongsTo(Node::class, 'node_id', 'node_id');
    }
}
