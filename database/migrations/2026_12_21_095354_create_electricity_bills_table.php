<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('electricity_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->char('month', 7);
            $table->decimal('amount', 10, 2);
            $table->unsignedInteger('units')->nullable();
            $table->string('bill_file')->nullable();
            $table->foreignId('entered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['house_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('electricity_bills');
    }
};