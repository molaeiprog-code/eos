<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // روابط
            $table->foreignId('invoice_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('customer_id')
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreignId('contract_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            // اطلاعات پرداخت
            $table->decimal('amount', 15, 2);
            $table->enum('payment_method', [
                'cash', 'card', 'bank_transfer', 'check', 'online'
            ]);
            $table->timestamp('payment_date');
            $table->string('transaction_id')->nullable();
            $table->string('reference_number')->nullable();

            // اطلاعات بانک (برای واریز)
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();

            // اطلاعات چک
            $table->string('check_number')->nullable();
            $table->date('check_date')->nullable();
            $table->date('check_due_date')->nullable();

            // وضعیت
            $table->enum('status', [
                'pending', 'confirmed', 'rejected', 'refunded'
            ])->default('pending');

            // تأیید/رد
            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->timestamp('confirmed_at')->nullable();

            $table->foreignId('rejected_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // سایر
            $table->text('notes')->nullable();

            // تایم‌استمپ‌ها
            $table->timestamps();

            // ایندکس‌ها
            $table->index(['customer_id', 'status']);
            $table->index(['invoice_id', 'status']);
            $table->index(['payment_method', 'payment_date']);
            $table->index(['status', 'payment_date']);
            $table->index('transaction_id');
            $table->index('reference_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
