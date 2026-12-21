<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_photo_path', 255)->nullable()->after('email');
            $table->string('brand_name', 120)->nullable()->after('profile_photo_path');
            $table->string('theme_color', 30)->default('indigo')->after('brand_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['profile_photo_path', 'brand_name', 'theme_color']);
        });
    }
};
