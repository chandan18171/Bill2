<?php

namespace App\Models; // Define the namespace for the model

use Illuminate\Database\Eloquent\Model; // Import the base Model class

class Reading extends Model // Define the Reading model class
{
    /**
     * The attributes that are mass assignable.
     * These columns can be filled when creating a new record.
     */
    protected $fillable = [
        'user_id', // ID of the user who owns this reading
        'type', // Type of reading: water or electricity
        'reading_value', // The actual value from the meter
        'consumption', // Calculated consumption since last reading
        'date', // The date of the reading
    ];

    /**
     * Relationship: An individual reading belongs to a specific user.
     */
    public function user() // Define the user relationship
    {
        return $this->belongsTo(User::class); // This reading belongs to one user
    }
}
