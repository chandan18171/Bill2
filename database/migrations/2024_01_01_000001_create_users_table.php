<?php

use Illuminate\Database\Migrations\Migration; // Import the Migration class
use Illuminate\Database\Schema\Blueprint; // Import the Blueprint class for table definition
use Illuminate\Support\Facades\Schema; // Import the Schema facade for database operations

return new class extends Migration // Define a new anonymous class that extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void // The up method is called when running the migration
    {
        Schema::create('users', function (Blueprint $table) { // Create the 'users' table
            $table->id(); // Create an auto-incrementing ID column
            $table->string('name'); // Create a string column for the user's name
            $table->string('email')->unique(); // Create a unique string column for the user's email
            $table->string('password'); // Create a string column for the user's password
            $table->timestamps(); // Create 'created_at' and 'updated_at' timestamp columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void // The down method is called when rolling back the migration
    {
        Schema::dropIfExists('users'); // Drop the 'users' table if it exists
    }
};
