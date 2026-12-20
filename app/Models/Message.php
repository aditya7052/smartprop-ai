<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['lead_id', 'sender', 'message_text'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
