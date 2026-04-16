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
        Schema::table('gen_tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('confirmed_by')->nullable()->after('completed_at')
                  ->comment('ID tổ trưởng xác nhận');
            $table->timestamp('confirmed_at')->nullable()->after('confirmed_by')
                  ->comment('Thời điểm tổ trưởng xác nhận');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gen_tasks', function (Blueprint $table) {
            $table->dropColumn(['confirmed_by', 'confirmed_at']);
        });
    }
};
