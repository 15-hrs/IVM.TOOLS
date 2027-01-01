<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('canonical_url', 2048)->nullable()->change();
        });

        Schema::table('author_profiles', function (Blueprint $table) {
            $table->string('website', 2048)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('author_profiles', function (Blueprint $table) {
            $table->string('website')->nullable()->change();
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->string('canonical_url')->nullable()->change();
        });
    }
};
