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
        Schema::create('lockers', function (Blueprint $table) {
         
            $table->id(); 
            $table->string('locker_code')->unique(); 
            $table->string('status')->default('Available'); 
            $table->decimal('hourly_rate', 8, 2); 
            $table->string('location'); 
            $table->string('size');
            $table->string('door_action')->default('IDLE');
            $table->timestamp('reserved_until')->nullable();
            $table->decimal('battery_voltage', 5, 2)->nullable();
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lockers');
    }
};
