<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // روابط
            $table->foreignId('customer_id')
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('technician_id')
                ->constrained('users')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreignId('service_id')
                ->constrained()
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->foreignId('branch_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null')
                ->onUpdate('cascade');

            // زمان‌بندی
            $table->timestamp('scheduled_at');
            $table->integer('estimated_duration')->default(60); // دقیقه
            $table->integer('actual_duration')->nullable();

            // اطلاعات نوبت
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending',
                'confirmed',
                'in_progress',
                'completed',
                'cancelled',
                'no_show'
            ])->default('pending');

            $table->enum('type', ['onsite', 'remote'])->default('onsite');
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // زمان‌های ورود و خروج
            $table->timestamp('checkin_at')->nullable();
            $table->timestamp('checkout_at')->nullable();

            // بازخورد مشتری
            $table->text('customer_feedback')->nullable();
            $table->integer('customer_rating')->nullable(); // 1-5

            // لغو نوبت
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->text('cancellation_reason')->nullable();

            $table->timestamps();

            // ایندکس‌ها
            $table->index(['customer_id', 'scheduled_at']);
            $table->index(['technician_id', 'scheduled_at']);
            $table->index(['status', 'scheduled_at']);
            $table->index(['branch_id', 'scheduled_at']);
            $table->index(['type', 'scheduled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
