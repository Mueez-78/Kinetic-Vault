<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); // Ini bertindak sebagai payment_id
            $table->foreignId('rental_id')->constrained('rentals')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('locker_id')->constrained('lockers')->onDelete('cascade');
            
            // LAJUR BAHARU: Penentuan Jenis Bayaran
            $table->string('payment_type')->default('Rental'); // Boleh jadi 'Rental' atau 'Penalty'
            $table->foreignId('penalty_id')->nullable()->constrained('penalties')->onDelete('cascade'); // Boleh null jika ia bayaran sewa biasa

            $table->string('payment_status')->default('Pending'); 
            $table->decimal('amount', 8, 2);
            $table->string('payment_method')->nullable();
            //These 2 att important for toyyibpay
            $table->string('bill_code')->nullable(); 
            $table->string('transaction_id')->nullable(); 
            
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};