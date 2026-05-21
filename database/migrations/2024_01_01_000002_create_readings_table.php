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
        Schema::create('readings', function (Blueprint $table) { // Create the 'readings' table
            $table->id(); // Create an auto-incrementing ID column
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Create a foreign key to the 'users' table and delete readings if user is deleted
            $table->enum('type', ['water', 'electricity']); // Create an enum column for either water or electricity
            $table->decimal('reading_value', 10, 2); // Create a decimal column for the actual reading value
            $table->decimal('consumption', 10, 2); // Create a decimal column for the calculated consumption
            $table->date('date'); // Create a date column for when the reading was taken
            $table->timestamps(); // Create 'created_at' and 'updated_at' timestamp columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void // The down method is called when rolling back the migration
    {
        Schema::dropIfExists('readings'); // Drop the 'readings' table if it exists
    }
};
