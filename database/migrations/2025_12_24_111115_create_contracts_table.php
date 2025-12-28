<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('contract_type_id')->constrained()->onDelete('restrict');
            $table->string('contract_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('monthly_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['active', 'expired', 'terminated', 'pending'])->default('pending');
            $table->enum('payment_period', ['monthly', 'quarterly', 'yearly', 'one_time']);
            $table->integer('renewal_notice_days')->default(30);
            $table->json('included_services')->nullable(); // لیست سرویس‌های شامل
            $table->json('terms')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('auto_renewal')->default(false);
            $table->timestamp('last_renewal_at')->nullable();
            $table->timestamp('terminated_at')->nullable();
            $table->foreignId('terminated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('termination_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'end_date']);
            $table->index(['customer_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
