<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eventners', function (Blueprint $table) {
            $table->boolean('is_coming_soon')->default(false)->after('registration_status');
            $table->string('coming_soon_mode', 20)->default('teaser')->after('is_coming_soon');
            $table->timestamp('registration_open_at')->nullable()->after('coming_soon_mode');
            $table->boolean('coming_soon_hide_poster')->default(false)->after('registration_open_at');
            $table->boolean('coming_soon_waitlist_enabled')->default(true)->after('coming_soon_hide_poster');
            $table->string('coming_soon_note', 255)->nullable()->after('coming_soon_waitlist_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('eventners', function (Blueprint $table) {
            $table->dropColumn([
                'is_coming_soon',
                'coming_soon_mode',
                'registration_open_at',
                'coming_soon_hide_poster',
                'coming_soon_waitlist_enabled',
                'coming_soon_note',
            ]);
        });
    }
};
