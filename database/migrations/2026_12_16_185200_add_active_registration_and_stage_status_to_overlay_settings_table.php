<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('overlay_settings', function (Blueprint $table) {
            $table->foreignId('active_registration_id')
                ->nullable()
                ->after('active_category_id')
                ->constrained('registrations')
                ->nullOnDelete();
            $table->string('stage_status', 20)->default('hidden')->after('active_registration_id');
            $table->string('stage_break_label', 120)->nullable()->after('stage_status');
        });
    }

    public function down(): void
    {
        Schema::table('overlay_settings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('active_registration_id');
            $table->dropColumn(['stage_status', 'stage_break_label']);
        });
    }
};
