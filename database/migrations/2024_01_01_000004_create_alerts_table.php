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
        Schema::create('alerts', function (Blueprint $table) { // Create the 'alerts' table
            $table->id(); // Create an auto-incrementing ID column
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Create a foreign key to 'users' table
            $table->enum('type', ['water', 'electricity']); // Create an enum for alert type
            $table->string('message'); // Create a string column for the alert message
            $table->boolean('is_read')->default(false); // Create a boolean column for read status, defaults to false (not read)
            $table->timestamps(); // Create 'created_at' and 'updated_at' timestamp columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void // The down method is called when rolling back the migration
    {
        Schema::dropIfExists('alerts'); // Drop the 'alerts' table if it exists
    }
};
