<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rate extends Model
{
     protected $table = 'rate';
    protected $fillable = [
        'rate',
        'id_user',
        'id_blog'
    ];
   
}
