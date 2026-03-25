<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'festival_id',   // ОБЯЗАТЕЛЬНО
        'phone',
        'email',
        'quantity',
        'total',
        'payment',
        'user_id'
    ];

    // В модели Order
    public function festival()
{
    return $this->belongsTo(Fest::class, 'festival_id');
}

public function user()
{
    return $this->belongsTo(User::class);
}
}
