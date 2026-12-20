<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'telegram_chat_id', 'name', 'budget', 'preferred_location', 'lead_score', 'last_interacted_at'
    ];

    protected $casts = [
        'last_interacted_at' => 'datetime',
    ];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}
