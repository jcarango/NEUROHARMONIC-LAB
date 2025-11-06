<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gpio extends Model
{
    protected $fillable = ['name', 'pin_number', 'state'];

    public function therapies()
    {
        return $this->belongsToMany(Therapy::class)
            ->withPivot('inicio', 'duracion')
            ->withTimestamps();
    }
}
