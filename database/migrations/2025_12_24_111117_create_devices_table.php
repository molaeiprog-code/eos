<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            // ابتدا ستون‌ها را بدون foreign key ایجاد می‌کنیم
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('device_model_id');

            $table->string('serial_number')->unique();
            $table->string('name');

            $table->enum('type', [
                'attendance',
                'access_control',
                'software',
                'other'
            ])->default('attendance');

            $table->enum('status', [
                'active',
                'inactive',
                'maintenance',
                'defective',
                'retired'
            ])->default('active');

            $table->date('installation_date');
            $table->date('warranty_expiry')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_date')->nullable();
            $table->text('location')->nullable();
            $table->json('specifications')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index(['serial_number']);
            $table->index(['device_model_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};
