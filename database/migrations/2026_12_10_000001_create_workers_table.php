<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** موظفين المكتب (شاشة /office) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('role_key')->index();
            $table->unsignedTinyInteger('desk_index')->nullable()->unique();
            $table->string('shirt', 7)->default('#4fa3d1');
            $table->string('pants', 7)->default('#33323c');
            $table->string('skin', 7)->default('#e8b48c');
            $table->string('hair', 7)->default('#2b2b33');
            $table->string('idle_line')->nullable();
            $table->string('work_line')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workers');
    }
};
