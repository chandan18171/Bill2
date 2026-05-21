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
        Schema::create('settings', function (Blueprint $table) { // Create the 'settings' table
            $table->id(); // Create an auto-incrementing ID column
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Create a foreign key to 'users' table
            $table->decimal('price_water', 10, 2); // Create decimal column for water price per unit
            $table->decimal('price_electricity', 10, 2); // Create decimal column for electricity price per unit
            $table->decimal('limit_water', 10, 2); // Create decimal column for water consumption limit
            $table->decimal('limit_electricity', 10, 2); // Create decimal column for electricity consumption limit
            $table->timestamps(); // Create 'created_at' and 'updated_at' timestamp columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void // The down method is called when rolling back the migration
    {
        Schema::dropIfExists('settings'); // Drop the 'settings' table if it exists
    }
};
