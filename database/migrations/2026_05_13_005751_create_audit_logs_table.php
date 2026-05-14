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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            // user_id boleh kosong (nullable) kalau tindakan itu dibuat oleh sistem
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); 
            $table->string('action_type'); // Contoh: 'Admin Action', 'Rental', 'System'
            $table->string('description'); // Contoh: 'Admin suspend user John Doe'
            $table->string('ip_address')->nullable(); // (Pilihan) Rekod IP untuk sekuriti
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
