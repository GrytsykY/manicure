<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->decimal('service_price', 10, 2)
                ->nullable()
                ->after('service_id');

            $table->decimal('overtime_fee', 10, 2)
                ->default(0)
                ->after('service_price');

            $table->decimal('total_price', 10, 2)
                ->nullable()
                ->after('overtime_fee');

            $table->boolean('is_overtime')
                ->default(false)
                ->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'service_price',
                'overtime_fee',
                'total_price',
                'is_overtime',
            ]);
        });
    }
};
