<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function organizedEvents()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'student_id');
    }

    public function registeredEvents()
    {
        return $this->belongsToMany(Event::class, 'registrations', 'student_id', 'event_id')
            ->withPivot('status')->withTimestamps();
    }

    public function clubs()
    {
        return $this->belongsToMany(Club::class, 'club_members', 'student_id', 'club_id')
            ->withTimestamps();
    }

    public function campusNotifications()
    {
        return $this->hasMany(CampusNotification::class);
    }
}