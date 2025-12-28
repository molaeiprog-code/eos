<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();

            // دستگاه مربوطه
            $table->foreignId('device_id')
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // کارشناس انجام دهنده
            $table->foreignId('technician_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            // تاریخ‌ها
            $table->date('maintenance_date');
            $table->date('next_maintenance_date')->nullable();

            // اطلاعات تعمیر
            $table->enum('type', [
                'routine',
                'repair',
                'installation',
                'upgrade',
                'inspection',
                'calibration'
            ])->default('routine');

            $table->text('description');
            $table->decimal('cost', 15, 2)->default(0);
            $table->json('parts_used')->nullable();

            // وضعیت دستگاه
            $table->string('status_before', 50)->nullable();
            $table->string('status_after', 50)->nullable();

            // زمان‌بندی
            $table->decimal('hours_spent', 5, 2)->default(0);

            // گارانتی
            $table->boolean('warranty_applied')->default(false);

            // تأیید مشتری
            $table->boolean('customer_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            // سایر
            $table->text('notes')->nullable();

            // تایم‌استمپ‌ها
            $table->timestamps();

            // ایندکس‌ها
            $table->index(['device_id', 'maintenance_date']);
            $table->index(['technician_id', 'maintenance_date']);
            $table->index(['type', 'maintenance_date']);
            $table->index(['warranty_applied', 'maintenance_date']);
            $table->index(['customer_approved', 'maintenance_date']);
            $table->index('next_maintenance_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
