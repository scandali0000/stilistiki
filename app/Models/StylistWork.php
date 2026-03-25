<?php

// app/Models/StylistWork.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StylistWork extends Model
{
    protected $fillable = ['fest_id', 'image'];

    public function fest()
    {
        return $this->belongsTo(Fest::class);
    }
}