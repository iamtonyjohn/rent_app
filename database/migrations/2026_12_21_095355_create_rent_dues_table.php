<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rent_dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->char('month', 7);
            $table->enum('type', ['rent', 'electricity'])->default('rent');
            $table->unsignedInteger('amount_due');
            $table->timestamps();

            $table->unique(['member_id', 'month', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rent_dues');
    }
};