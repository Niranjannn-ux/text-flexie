<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('service_categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->json('images')->nullable(); // Array of image URLs
            $table->decimal('base_price', 10, 2);
            $table->string('price_unit')->default('per_hour'); // per_hour, per_day, per_project, etc.
            $table->json('pricing_options')->nullable(); // Flexible pricing structure
            $table->json('features')->nullable(); // Array of service features
            $table->json('requirements')->nullable(); // Client requirements
            $table->string('location')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('min_duration')->default(1); // Minimum duration in hours
            $table->integer('max_duration')->nullable(); // Maximum duration in hours
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('review_count')->default(0);
            $table->integer('booking_count')->default(0);
            $table->json('availability_schedule')->nullable(); // Weekly availability
            $table->timestamps();
            
            $table->index(['provider_id', 'is_available']);
            $table->index(['category_id', 'is_available']);
            $table->index(['is_featured', 'is_available']);
            $table->index('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
