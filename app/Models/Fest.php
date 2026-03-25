<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fest extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'date',
        'price',
        'location',
        'image',
        'category'
    ];

    public function works()
{
    return $this->hasMany(\App\Models\StylistWork::class);
}
}
