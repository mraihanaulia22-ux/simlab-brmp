<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->string('customer_sample_code', 100)->nullable()->after('sample_code');
            $table->unsignedBigInteger('price')->nullable()->after('unit');
        });

        Schema::table('sample_registrations', function (Blueprint $table) {
            $table->unsignedBigInteger('total_price')->default(0)->after('notes');
            $table->string('payment_status', 30)->default('belum_bayar')->after('total_price');
            $table->unsignedBigInteger('paid_amount')->default(0)->after('payment_status');
            $table->dateTime('paid_at')->nullable()->after('paid_amount');
            $table->text('payment_notes')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('samples', function (Blueprint $table) {
            $table->dropColumn(['customer_sample_code', 'price']);
        });

        Schema::table('sample_registrations', function (Blueprint $table) {
            $table->dropColumn([
                'total_price',
                'payment_status',
                'paid_amount',
                'paid_at',
                'payment_notes',
            ]);
        });
    }
};
