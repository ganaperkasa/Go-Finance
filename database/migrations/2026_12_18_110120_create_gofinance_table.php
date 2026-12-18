<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('type', 10)->default('EXPENSE');
            $t->string('name', 60);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->unique(['type', 'name']);
        });

        Schema::create('work_sessions', function (Blueprint $t) {
            $t->id();
            $t->date('session_date')->index();
            $t->time('start_time')->nullable();
            $t->time('end_time')->nullable();
            $t->text('notes')->nullable();
            $t->string('status', 10)->default('OPEN');
            $t->timestamps();
        });

        Schema::create('incomes', function (Blueprint $t) {
            $t->id();
            $t->date('transaction_date')->index();
            $t->string('income_type', 20);
            $t->string('service_type', 40);
            $t->string('description')->nullable();
            $t->unsignedBigInteger('amount');
            $t->unsignedInteger('order_count')->default(0);
            $t->foreignId('work_session_id')->nullable()->constrained()->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['transaction_date', 'service_type']);
        });

        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->date('transaction_date')->index();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('description')->nullable();
            $t->unsignedBigInteger('amount');
            $t->foreignId('work_session_id')->nullable()->constrained()->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('targets', function (Blueprint $t) {
            $t->id();
            $t->string('period_type', 10)->default('MONTHLY');
            $t->date('period_start');
            $t->unsignedBigInteger('target_amount');
            $t->timestamps();
            $t->unique(['period_type', 'period_start']);
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('setting_key', 60)->unique();
            $t->text('setting_value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'targets', 'expenses', 'incomes', 'work_sessions', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
