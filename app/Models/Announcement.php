<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'title',
        'message',
        'posted_at',
    ];

    protected $casts = [
        'posted_at' => 'datetime',
    ];

    // Announcement belongs to an event
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}