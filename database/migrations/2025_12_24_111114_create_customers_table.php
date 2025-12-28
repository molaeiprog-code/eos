<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            // ارتباط با کاربر
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // ارتباط با شعبه
            $table->foreignId('branch_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null')
                ->onUpdate('cascade');

            // کارشناس مسئول
            $table->foreignId('technician_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            // اطلاعات شرکت/شخص
            $table->string('company_name')->nullable();
            $table->string('phone', 11)->unique();
            $table->string('national_code', 10)->nullable()->unique();

            // آدرس
            $table->text('address')->nullable();
            $table->string('postal_code', 10)->nullable();

            // وضعیت
            $table->enum('status', ['active', 'inactive', 'suspended'])
                ->default('active')
                ->index();

            // مالی
            $table->decimal('credit_balance', 15, 2)
                ->default(0)
                ->comment('موجودی اعتبار مشتری');

            $table->decimal('total_debt', 15, 2)
                ->default(0)
                ->comment('مجموع بدهی مشتری');

            // قرارداد
            $table->boolean('has_active_contract')
                ->default(false)
                ->index();

            $table->timestamp('last_contract_update')
                ->nullable();

            // سایر
            $table->text('notes')->nullable();

            // تایم‌استمپ‌ها
            $table->timestamps();
            $table->softDeletes();

            // ایندکس‌های ترکیبی
            $table->index(['branch_id', 'status']);
            $table->index(['technician_id', 'status']);
            $table->index(['has_active_contract', 'status']);
            $table->index(['created_at', 'status']);
        });

        // **هیچ تریگری اینجا وجود ندارد - Observer کار را انجام می‌دهد**
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
