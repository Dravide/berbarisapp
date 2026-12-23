<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventners', function (Blueprint $table) {
            if (! Schema::hasColumn('eventners', 'dp1_role')) {
                $table->string('dp1_role', 16)->default('absen')->after('dp_token');
            }
        });
    }

    public function down(): void
    {
        Schema::table('eventners', function (Blueprint $table) {
            if (Schema::hasColumn('eventners', 'dp1_role')) {
                $table->dropColumn('dp1_role');
            }
        });
    }
};
