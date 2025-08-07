<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class brands extends Model
{
    protected $table = 'brands';
    protected $fillable = [
        'name',
        'description',
        'id_category'
    ];
}
