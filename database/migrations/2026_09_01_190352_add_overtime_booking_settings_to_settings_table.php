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
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('allow_overtime_booking')
                ->default(false)
                ->after('reminder_time');

            $table->decimal('overtime_fee', 10, 2)
                ->default(100)
                ->after('allow_overtime_booking');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'allow_overtime_booking',
                'overtime_fee',
            ]);
        });
    }
};
