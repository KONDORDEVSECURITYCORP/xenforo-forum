<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Node extends Model
{
    protected $table = 'xf_node';
    protected $primaryKey = 'node_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'node_name',
        'node_type_id',
        'parent_node_id',
        'display_order',
        'display_in_list',
        'lft',
        'rgt',
        'depth',
        'style_id',
        'breadcrumb_data',
    ];

    protected $casts = [
        'display_in_list' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(Node::class, 'parent_node_id', 'node_id');
    }

    public function children()
    {
        return $this->hasMany(Node::class, 'parent_node_id', 'node_id')
            ->orderBy('display_order');
    }

    public function forum()
    {
        return $this->hasOne(Forum::class, 'node_id', 'node_id');
    }

    public function category()
    {
        return $this->hasOne(Category::class, 'node_id', 'node_id');
    }

    public function isCategory()
    {
        return $this->node_type_id === 'Category';
    }

    public function isForum()
    {
        return $this->node_type_id === 'Forum';
    }

    public function scopeVisible($query)
    {
        return $query->where('display_in_list', 1);
    }

    public function scopeRootNodes($query)
    {
        return $query->where('parent_node_id', 0);
    }
}
