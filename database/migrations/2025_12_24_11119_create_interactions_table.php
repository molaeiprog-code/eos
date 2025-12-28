<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('type', [
                'call', 'sms', 'email', 'ticket',
                'note', 'appointment', 'payment', 'contract'
            ]);
            $table->string('subject');
            $table->text('content')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('interaction_date')->useCurrent();
            $table->timestamps();

            $table->index(['customer_id', 'type', 'interaction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interactions');
    }
};
