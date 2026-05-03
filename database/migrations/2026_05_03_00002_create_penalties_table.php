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
    Schema::create('penalties', function (Blueprint $table) {
        $table->id(); // Ini bertindak sebagai penalty_id
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('rental_id')->constrained('rentals')->onDelete('cascade');
        $table->integer('overstay_minutes');
        $table->decimal('penalty_amount', 8, 2);
        $table->string('status')->default('Unpaid'); // Contoh: Unpaid, Paid
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penalties');
    }
};
