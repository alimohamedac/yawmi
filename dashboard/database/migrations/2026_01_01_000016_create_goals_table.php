<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('title');
            $table->string('scope', 16)->default('month'); // year / quarter / month
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month')->nullable();
            $table->unsignedSmallInteger('target')->default(1);
            $table->unsignedSmallInteger('progress')->default(0);
            $table->boolean('is_done')->default(false);
            $table->timestamps();

            $table->index(['scope', 'year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};
