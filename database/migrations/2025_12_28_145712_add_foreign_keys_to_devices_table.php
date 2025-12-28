<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            // ابتدا مطمئن شویم جدول‌ها وجود دارند
            if (Schema::hasTable('customers') && Schema::hasTable('device_models')) {
                // اضافه کردن foreign key برای customer_id
                $table->foreign('customer_id')
                    ->references('id')
                    ->on('customers')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');

                // اضافه کردن foreign key برای device_model_id
                $table->foreign('device_model_id')
                    ->references('id')
                    ->on('device_models')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['device_model_id']);
        });
    }
};
