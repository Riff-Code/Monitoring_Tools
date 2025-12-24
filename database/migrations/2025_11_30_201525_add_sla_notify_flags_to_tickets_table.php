<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->boolean('assign_sla_notified')
                ->default(false)
                ->after('assign_sla_status');

            $table->boolean('work_sla_notified')
                ->default(false)
                ->after('work_sla_status');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn(['assign_sla_notified', 'work_sla_notified']);
        });
    }
};
