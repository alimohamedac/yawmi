<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * توكن ثابت للتولز الخارجية (بوت تيليجرام / واتساب / سكريبت) — منفصل عن توكن الصفحة
 * اللي بيتغير مع كل دخول. بيتخزن sha256 بس، وبيتعمل بـ php artisan yawmi:office-token
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('office_api_token', 64)->nullable()->unique()->after('office_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['office_api_token']);
            $table->dropColumn('office_api_token');
        });
    }
};
