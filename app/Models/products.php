<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'price',
        'id_category',
        'id_user',
        'id_brand',
        'status',
        'sale',
        'company',
        'image',
        'detail'
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
    public function category()
    {
        return $this->belongsTo(category::class, 'id_category', 'id');
    }
    public function brand()
    {
        return $this->belongsTo(brands::class, 'id_brand', 'id');
    }
}
