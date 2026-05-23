<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->boolean('notify_new_reports')->default(true);
        $table->boolean('notify_payments')->default(true);
        $table->boolean('notify_hardware_offline')->default(true);
        $table->boolean('auto_unlock')->default(true);
        $table->boolean('auto_penalty')->default(false);
        $table->boolean('auto_maintenance')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
