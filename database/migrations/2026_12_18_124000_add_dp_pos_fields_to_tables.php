<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventners', function (Blueprint $table) {
            $table->string('dp_token', 64)->nullable()->unique();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->timestamp('dp1_at')->nullable();
            $table->string('dp1_photo_path')->nullable()->after('dp1_at');
            $table->string('dp1_notes', 500)->nullable()->after('dp1_photo_path');
            $table->timestamp('dp2_at')->nullable()->after('dp1_notes');
            $table->string('dp2_danton_status', 20)->default('hadir')->after('dp2_at');
            $table->string('dp2_notes', 500)->nullable()->after('dp2_danton_status');
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->string('dp2_status', 20)->default('hadir');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('dp2_status');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['dp1_at', 'dp1_photo_path', 'dp1_notes', 'dp2_at', 'dp2_danton_status', 'dp2_notes']);
        });

        Schema::table('eventners', function (Blueprint $table) {
            $table->dropColumn('dp_token');
        });
    }
};
