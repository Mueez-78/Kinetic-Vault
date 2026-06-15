<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id(); // This acts as payment_id
            $table->foreignId('rental_id')->constrained('rentals')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('locker_id')->constrained('lockers')->onDelete('cascade');
            //Determining Payment Type
            $table->string('payment_type')->default('Rental'); //'Rental' or 'Penalty'
            $table->foreignId('penalty_id')->nullable()->constrained('penalties')->onDelete('cascade'); 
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