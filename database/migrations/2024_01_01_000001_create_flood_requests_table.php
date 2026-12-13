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
        Schema::create('flood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('area_name');
            $table->string('latitude');
            $table->string('longitude');
            $table->string('need_type');
            $table->text('description')->nullable();
            $table->string('urgency')->default('normal');
            $table->string('status')->default('pending'); // pending, verified, in_progress, completed, rejected
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->foreignId('volunteer_id')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flood_requests');
    }
};
