<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * مهام المكتب. الاسم office_tasks مش tasks عشان جدول tasks
 * مستخدم أصلاً في اللوحة اليومية (بأعمدة تانية خالص).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('office_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('kind', ['agent', 'self'])->default('agent');
            $table->string('role_key')->nullable();
            $table->enum('source', ['telegram', 'whatsapp', 'manual'])->default('manual');
            $table->enum('status', ['waiting', 'working', 'done'])->default('waiting');
            $table->enum('assignment', ['auto', 'manual'])->default('auto');
            $table->foreignId('worker_id')->nullable()->constrained('workers')->nullOnDelete();
            $table->float('progress')->default(0);
            $table->unsignedInteger('duration')->nullable();
            $table->text('note')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'worker_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_tasks');
    }
};
