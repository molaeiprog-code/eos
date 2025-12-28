<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_models', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('manufacturer');
            $table->enum('category', [
                'attendance',
                'access_control',
                'time_clock',
                'biometric',
                'software',
                'other'
            ])->default('attendance');
            $table->enum('type', [
                'fingerprint',
                'face',
                'card',
                'mobile',
                'desktop',
                'cloud'
            ])->default('fingerprint');
            $table->text('description')->nullable();
            $table->json('specifications')->nullable();
            $table->integer('default_warranty_months')->default(12);
            $table->boolean('is_active')->default(true);
            $table->json('support_documentation')->nullable();
            $table->string('image_url')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category', 'is_active']);
            $table->index(['manufacturer', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_models');
    }
};
