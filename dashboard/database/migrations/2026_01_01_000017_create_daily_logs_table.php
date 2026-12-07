<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->date('day');
            $table->unsignedTinyInteger('score')->default(0); // ٠..١٠٠
            $table->unsignedSmallInteger('tasks_total')->default(0);
            $table->unsignedSmallInteger('tasks_done')->default(0);
            $table->timestamps();

            $table->unique(['day']);
            $table->index(['user_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_logs');
    }
};
