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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('noti_id'); // Creates the Primary Key named noti_id
            $table->foreignId('user_id'); // Links to the user who receives the noti
            $table->string('title'); // Notification title
            $table->text('message'); // The main content
            $table->string('type'); // E.g., 'Report', 'Payment', etc.
            $table->boolean('is_read')->default(0); // 0 = unread, 1 = read
            $table->timestamps(); // Automatically creates created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};