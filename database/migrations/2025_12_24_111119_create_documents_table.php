<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->morphs('documentable'); // برای اتصال به مشتری، قرارداد، دستگاه و...
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('title');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type');
            $table->unsignedBigInteger('file_size');
            $table->enum('type', [
                'contract', 'receipt', 'invoice', 'warranty',
                'installation_certificate', 'maintenance_report',
                'identity', 'legal', 'other'
            ]);
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamp('expiry_date')->nullable();
            $table->timestamps();

            $table->index(['documentable_type', 'documentable_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
