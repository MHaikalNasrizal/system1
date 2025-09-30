<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'azure_person_id',
        'face_image_path',
        'face_registered_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'face_registered_at' => 'datetime',
    ];

    /**
     * Check if user is an admin
     */
    public function isAdmin()
    {
        // Simple admin check - you can modify this based on your admin logic
        return $this->email === 'admin@example.com' ||
            $this->hasRole('admin') ||
            in_array($this->email, config('app.admin_emails', []));
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($role)
    {
        // This is a placeholder - implement based on your role system
        return isset($this->role) && $this->role === $role;
    }
}
