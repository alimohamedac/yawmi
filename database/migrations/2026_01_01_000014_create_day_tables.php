<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // بلوكات رسمة اليوم
        Schema::create('day_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->date('day');
            $table->unsignedSmallInteger('start_minute'); // ٠ = ١٢ بالليل
            $table->unsignedSmallInteger('end_minute');
            $table->string('label');
            $table->string('kind', 16)->default('work');
            $table->timestamps();

            $table->index(['day', 'start_minute']);
        });

        // عدادات اليوم (المية، التايمر) — صف واحد لكل مفتاح في اليوم
        Schema::create('day_counters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->date('day');
            $table->string('key', 32);
            $table->string('label');
            $table->unsignedSmallInteger('target')->default(0);
            $table->unsignedInteger('value')->default(0);
            $table->timestamp('started_at')->nullable(); // للتايمر
            $table->timestamps();

            $table->unique(['day', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('day_counters');
        Schema::dropIfExists('day_blocks');
    }
};
