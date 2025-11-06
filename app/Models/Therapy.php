<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Therapy extends Model
{
    protected $fillable = [
        'id',
        'name',
        'description',
        'audio',
        'is_active'
    ];

    public function gpios()
    {
        return $this->belongsToMany(Gpio::class, 'therapy_gpio')
            ->withPivot('inicio', 'duracion');
    }

    public function getAudioUrlAttribute()
    {
        return $this->audio ? asset('storage/audios' . $this->audio) : null;
    }
}