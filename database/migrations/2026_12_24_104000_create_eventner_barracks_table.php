<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventner_barracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eventner_id')->constrained()->cascadeOnDelete();
            $table->foreignId('competition_category_id')->nullable()->constrained('competition_categories')->nullOnDelete();
            $table->string('name');
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->unsignedSmallInteger('capacity_teams')->default(3);
            $table->string('pic_name')->nullable();
            $table->string('pic_phone', 30)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['eventner_id', 'sort_order']);
        });

        Schema::table('eventners', function (Blueprint $table) {
            $table->unsignedSmallInteger('barrack_default_capacity')->default(3)->after('handover_notes');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('barrack_id')
                ->nullable()
                ->after('competition_series_id')
                ->constrained('eventner_barracks')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('barrack_id');
        });

        Schema::table('eventners', function (Blueprint $table) {
            $table->dropColumn('barrack_default_capacity');
        });

        Schema::dropIfExists('eventner_barracks');
    }
};
