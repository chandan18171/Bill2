<?php

namespace App\Models; // Define the namespace for the model

use Illuminate\Database\Eloquent\Model; // Import the base Model class

class Alert extends Model // Define the Alert model class
{
    /**
     * The attributes that are mass assignable.
     * These columns can be filled when creating a new record.
     */
    protected $fillable = [
        'user_id', // ID of the user who receives this alert
        'type', // Type of alert: water or electricity
        'message', // The alert message content
        'is_read', // Status whether the alert has been read (true/false)
    ];

    /**
     * Relationship: An alert belongs to a specific user.
     */
    public function user() // Define the user relationship
    {
        return $this->belongsTo(User::class); // This alert belongs to one user
    }
}
