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
            $table->time('overtime_start_time')
                ->default('18:00')
                ->after('overtime_fee');

            $table->time('overtime_end_time')
                ->default('21:00')
                ->after('overtime_start_time');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'overtime_start_time',
                'overtime_end_time',
            ]);
        });
    }
};
