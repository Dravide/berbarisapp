<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventner_waitlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eventner_id')->constrained('eventners')->cascadeOnDelete();
            $table->string('school_name', 180)->nullable();
            $table->string('whatsapp', 30);
            $table->string('category_interest', 120)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();

            $table->unique(['eventner_id', 'whatsapp']);
            $table->index(['eventner_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventner_waitlists');
    }
};
