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
        Schema::create('issue_reports', function (Blueprint $table) {
            $table->id();
            
            // 1. Siapa yang buat report?
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->foreignId('locker_id')->nullable()->constrained()->onDelete('set null');
            
            // 2. Kategori masalah (Physical Damage, Payment Issue, dll)
            $table->string('category'); 
            
            // 3. Huraian masalah daripada user
            $table->text('description');
            
            // 4. Bukti gambar (simpan path fail)
            $table->string('attachment_path')->nullable(); 
            
            // 5. Status report (Sangat penting untuk tab kat Admin Dashboard)
            $table->string('status')->default('pending'); 

            // 6. Ruangan untuk admin balas
            $table->text('admin_reply')->nullable();
            
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issue_reports');
    }
};
