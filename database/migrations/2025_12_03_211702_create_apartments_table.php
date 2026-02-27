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
        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('govermenate');
            $table->string('govermenate_ar')->nullable();
            
            $table->string('city');
            $table->string('city_ar')->nullable();

            $table->decimal('price_per_night', 10, 2);
            $table->integer('area')->nullable();
            $table->integer('floor_number')->nullable();
            $table->integer('number_of_rooms');
            $table->string('main_image_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};
