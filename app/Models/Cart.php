<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'fest_id', 'quantity'];

    public function fest()
    {
        return $this->belongsTo(Fest::class, 'fest_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}