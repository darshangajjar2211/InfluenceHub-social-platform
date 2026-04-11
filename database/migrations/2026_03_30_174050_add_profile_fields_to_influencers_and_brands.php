<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('influencers', function (Blueprint $table) {
            $table->string('location')->nullable()->after('bio');
            $table->string('tiktok_link')->nullable()->after('platform');
            $table->string('youtube_link')->nullable()->after('tiktok_link');
            $table->integer('package_price')->nullable()->after('followers');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->string('industry')->nullable()->after('company_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('influencers', function (Blueprint $table) {
            $table->dropColumn(['location', 'tiktok_link', 'youtube_link', 'package_price']);
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn(['industry']);
        });
    }
};
