<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_rundowns', function (Blueprint $table) {
            $table->string('location', 80)->nullable()->after('title');
        });
    }

    public function down(): void
    {
        Schema::table('event_rundowns', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};
