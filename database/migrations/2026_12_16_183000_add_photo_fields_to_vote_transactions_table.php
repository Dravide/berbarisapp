<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vote_transactions', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('comment');
            $table->boolean('photo_hidden')->default(false)->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('vote_transactions', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'photo_hidden']);
        });
    }
};
