<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class comments extends Model
{
    protected $table = 'comments';
    protected $fillable = [
        'cmt',
        'id_blog',
        'id_user',
        'avatar',
        'name',
        'parent_id',
        'level'
    ];
     public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
     public function blog()
    {
        return $this->belongsTo(blog::class, 'id_blog', 'id');
    }

    public function children()
    {
        return $this->hasMany(comments::class, 'parent_id');
    }
}
