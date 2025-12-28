<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::disableForeignKeyConstraints();

        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // اطلاعات اصلی
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();

            // نقش و وضعیت
            $table->enum('role', ['admin', 'manager', 'technician', 'customer'])
                ->default('customer');
            $table->boolean('is_active')->default(true);

            // اطلاعات تخصصی (برای کارشناسان)
            $table->json('specialties')->nullable();
            $table->json('working_hours')->nullable();

            // آواتار
            $table->string('avatar')->nullable();

            // شعبه
            $table->foreignId('branch_id')
                ->nullable()
                ->constrained()
                ->onDelete('set null')
                ->onUpdate('cascade');

            // لاگ
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();

            // Soft Deletes
            $table->softDeletes(); // این خط را اضافه کنید
            $table->timestamps();

            // ایندکس‌ها
            $table->index(['role', 'is_active']);
            $table->index(['branch_id', 'role']);
            $table->index(['email', 'deleted_at']);
        });

        Schema::enableForeignKeyConstraints();

    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
