<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Remember which house each payment was for, so a member moving house
// does not move old payments to the new owner.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('house_id')->nullable()->after('member_id')->constrained('houses')->nullOnDelete();
        });

        DB::statement('UPDATE payments SET house_id = (SELECT house_id FROM members WHERE members.id = payments.member_id)');
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('house_id');
        });
    }
};
