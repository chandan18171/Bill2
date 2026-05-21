<?php

namespace App\Models; // Define the namespace for the model

use Illuminate\Foundation\Auth\User as Authenticatable; // Import the Authenticatable class for user authentication
use Illuminate\Notifications\Notifiable; // Import the Notifiable trait for sending notifications

class User extends Authenticatable // Define the User model class
{
    use Notifiable; // Use the Notifiable trait

    /**
     * The attributes that are mass assignable.
     * These are the columns we can fill using User::create()
     */
    protected $fillable = [
        'name', // The name of the user
        'email', // The email of the user
        'password', // The password of the user
        'role', // The role of the user (admin/user)
        'is_active', // Whether the user account is active
        'dob', // Date of Birth
        'phone', // Phone number
    ];

    /**
     * Check if the user is an admin.
     */
    public function isAdmin() // Helper to check if user is admin
    {
        return $this->role === 'admin'; // Returns true if role is admin
    }

    /**
     * Check if the user is active.
     */
    public function isActive() // Helper to check if user is active
    {
        return (bool) $this->is_active; // Returns true if is_active is 1/true
    }

    /**
     * Relationship: A user can have many readings.
     */
    public function readings() // Define the readings relationship
    {
        return $this->hasMany(Reading::class); // One user has many readings
    }

    /**
     * Relationship: A user can have many settings (usually one, but hasMany is simple).
     */
    public function settings() // Define the settings relationship
    {
        return $this->hasMany(Setting::class); // One user has many settings
    }

    /**
     * Relationship: A user can have many alerts.
     */
    public function alerts() // Define the alerts relationship
    {
        return $this->hasMany(Alert::class); // One user has many alerts
    }
}
