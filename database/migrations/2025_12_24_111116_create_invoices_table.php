<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // شماره فاکتور
            $table->string('invoice_number')->unique();

            // رابطه polymorphic
            $table->morphs('invoiceable'); // این خط به طور خودکار ایندکس ایجاد می‌کند

            // مشتری
            $table->foreignId('customer_id')
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // شعبه
            $table->foreignId('branch_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null')
                ->onUpdate('cascade');

            // تاریخ‌ها
            $table->date('issue_date');
            $table->date('due_date');

            // مبالغ
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2)->default(0);

            // وضعیت
            $table->enum('status', [
                'draft', 'sent', 'partial', 'paid', 'overdue', 'cancelled'
            ])->default('draft');

            // پرداخت
            $table->enum('payment_method', [
                'cash', 'card', 'bank_transfer', 'check', 'online'
            ])->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->string('transaction_id')->nullable();

            // سایر
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();

            // زمان‌بندی
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->text('cancellation_reason')->nullable();

            // تایم‌استمپ‌ها
            $table->timestamps();
            $table->softDeletes();

            // ایندکس‌ها
            // $table->index(['invoiceable_type', 'invoiceable_id']); // این خط حذف شود (تکراری است)
            $table->index(['customer_id', 'status']);
            $table->index(['status', 'due_date']);
            $table->index('invoice_number');
            $table->index(['issue_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
