<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->string('phone');
            $table->text('message');
            $table->boolean('success')->default(false);
            $table->json('response')->nullable();
            $table->foreignId('sent_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->string('ip_address')->nullable();
            $table->string('tracking_id')->nullable();
            $table->timestamps();

            $table->index(['phone', 'created_at']);
            $table->index(['success', 'created_at']);
            $table->index(['sent_by', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_logs');
    }
};
