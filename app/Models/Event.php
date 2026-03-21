<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'event_date',
        'start_time',
        'end_time',
        'event_type',
        'status',
        'max_attendees',
    ];

    // Event has many registrations
    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    // Event belongs to many users (through registrations)
    public function users()
    {
        return $this->belongsToMany(User::class, 'registrations')
                    ->withPivot('status', 'registered_at')
                    ->withTimestamps();
    }

    // Event has many announcements
    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    // Event belongs to a category
    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

    // Event belongs to an organizer
    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    // Helper: count of joined students
    public function joinedCount()
    {
        return $this->registrations()->count();
    }

    // Helper: is event full?
    public function isFull()
    {
        if (!$this->max_attendees) return false;
        return $this->joinedCount() >= $this->max_attendees;
    }
}