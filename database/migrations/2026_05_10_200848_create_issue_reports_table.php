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
            
            // 1. Who made the report?
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('locker_id')->nullable()->constrained()->onDelete('set null');
            // 2. Issue category (Physical Damage, Payment Issue, etc.)
            $table->string('category'); 
            // 3. Problem description from the user
            $table->text('description');
            // 4. Image proof (save file path)
            $table->string('attachment_path')->nullable(); 
            // 5. Report status (Very important for the tab on the Admin Dashboard)
            $table->string('status')->default('pending'); 
            // 6. Space for admin reply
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