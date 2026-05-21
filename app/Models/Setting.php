<?php

namespace App\Models; // Define the namespace for the model

use Illuminate\Database\Eloquent\Model; // Import the base Model class

class Setting extends Model // Define the Setting model class
{
    /**
     * The attributes that are mass assignable.
     * These columns can be filled when creating a new record.
     */
    protected $fillable = [
        'price_water', // Price per unit of water
        'price_electricity', // Price per unit of electricity
        'limit_water', // Monthly consumption limit for water
        'limit_electricity', // Monthly consumption limit for electricity
    ];
}
