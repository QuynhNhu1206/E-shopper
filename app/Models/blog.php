<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class blog extends Model
{
    protected $table = 'blog';
    protected $fillable = [
        'title',
        'id_user',
        'image',
        'description',
        'content'
    ];
     public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
    
}
