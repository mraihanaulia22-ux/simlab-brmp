<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('test_types', function (Blueprint $table) {
            $table->string('category', 30)->nullable()->after('code');
            $table->unsignedInteger('sort_order')->default(0)->after('category');
        });

        Schema::table('samples', function (Blueprint $table) {
            $table->decimal('weight_grams', 10, 2)->nullable()->after('unit');
            $table->string('packaging', 50)->nullable()->after('weight_grams');
            $table->string('condition', 50)->nullable()->after('packaging');
            $table->string('origin_village', 100)->nullable()->after('condition');
            $table->string('origin_district', 100)->nullable()->after('origin_village');
            $table->string('origin_regency', 100)->nullable()->after('origin_district');
            $table->string('origin_province', 100)->nullable()->after('origin_regency');
            $table->string('origin_gps', 100)->nullable()->after('origin_province');
        });

        Schema::table('sample_registrations', function (Blueprint $table) {
            $table->string('project_title', 255)->nullable()->after('notes');
            $table->date('analysis_completed_at')->nullable()->after('paid_at');
            $table->date('lhu_received_at')->nullable()->after('analysis_completed_at');
        });
    }

    public function down(): void
    {
        Schema::table('test_types', function (Blueprint $table) {
            $table->dropColumn(['category', 'sort_order']);
        });

        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn([
                'weight_grams',
                'packaging',
                'condition',
                'origin_village',
                'origin_district',
                'origin_regency',
                'origin_province',
                'origin_gps',
            ]);
        });

        Schema::table('sample_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'project_title',
                'analysis_completed_at',
                'lhu_received_at',
            ]);
        });
    }
};
