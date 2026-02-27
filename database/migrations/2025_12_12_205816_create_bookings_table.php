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
        Schema::create('bookings', function (Blueprint $table) {
         $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // المستأجر
            $table->foreignId('apartment_id')->constrained('apartments')->cascadeOnDelete(); // الشقة
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled','update_pending'])->default('pending');
            $table->decimal('total_price', 10, 2);
            $table->enum('payment_method', ['cash', 'credit_card'])->default('cash'); 

            $table->date('requested_start_date')->nullable();
            $table->date('requested_end_date')->nullable();
            $table->string('requested_payment_method')->nullable();
           $table->decimal('requested_total_price', 10, 2)->unsigned()->nullable();
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
