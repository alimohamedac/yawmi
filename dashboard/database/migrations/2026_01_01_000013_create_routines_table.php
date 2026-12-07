<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('name');
            $table->string('slot', 16)->default('morning'); // morning / evening
            $table->unsignedTinyInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['slot', 'position']);
        });

        Schema::create('routine_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
            $table->date('day');
            $table->boolean('is_done')->default(true);
            $table->timestamps();

            $table->unique(['routine_id', 'day']); // يمنع تكرار نفس الروتين في نفس اليوم
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routine_checks');
        Schema::dropIfExists('routines');
    }
};
