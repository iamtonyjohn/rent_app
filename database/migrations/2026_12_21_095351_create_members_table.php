<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('house_id')->nullable()->constrained('houses')->nullOnDelete();
            $table->string('job_details')->nullable();
            $table->string('emergency_name', 120)->nullable();
            $table->string('emergency_phone', 15)->nullable();
            $table->char('aadhaar_last4', 4)->nullable();
            $table->unsignedInteger('advance_amount')->default(0);
            $table->date('joined_on');
            $table->date('left_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};