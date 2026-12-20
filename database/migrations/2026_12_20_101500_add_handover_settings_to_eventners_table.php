<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('eventners', 'handover_tax_label')) {
            Schema::table('eventners', function (Blueprint $table) {
                $table->string('handover_tax_label')->nullable()->default('Potongan Pajak');
                $table->string('handover_tax_type', 16)->default('percent');
                $table->decimal('handover_tax_value', 12, 2)->default(0);
                $table->string('handover_app_fee_label')->nullable()->default('Potongan Aplikasi Berbaris.app');
                $table->string('handover_app_fee_type', 16)->default('percent');
                $table->decimal('handover_app_fee_value', 12, 2)->default(0);
                $table->string('handover_first_party_name')->nullable()->default('Tim Berbaris.app');
                $table->text('handover_notes')->nullable();
            });
        }

        // Pastikan paket berbayar yang sudah ada tetap mendapat fitur fcm_broadcast
        if (Schema::hasTable('saas_plans') && Schema::hasTable('saas_plan_feature')) {
            $paidPlanIds = DB::table('saas_plans')
                ->where('is_free', false)
                ->pluck('id');

            foreach ($paidPlanIds as $planId) {
                $exists = DB::table('saas_plan_feature')
                    ->where('saas_plan_id', $planId)
                    ->where('feature_key', 'fcm_broadcast')
                    ->exists();
                if (! $exists) {
                    DB::table('saas_plan_feature')->insert([
                        'saas_plan_id' => $planId,
                        'feature_key' => 'fcm_broadcast',
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('eventners', function (Blueprint $table) {
            $table->dropColumn([
                'handover_tax_label',
                'handover_tax_type',
                'handover_tax_value',
                'handover_app_fee_label',
                'handover_app_fee_type',
                'handover_app_fee_value',
                'handover_first_party_name',
                'handover_notes',
            ]);
        });
    }
};
