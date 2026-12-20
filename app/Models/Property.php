<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'title', 'location', 'bhk', 'price', 'status', 'description'
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
