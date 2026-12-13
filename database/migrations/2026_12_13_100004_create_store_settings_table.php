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
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name', 120);
            $table->string('logo', 255)->nullable();
            $table->string('headline', 200);
            $table->string('slogan', 255);
            $table->string('hero_banner', 255)->nullable();
            $table->text('description');
            $table->text('history')->nullable();
            $table->text('advantages')->nullable();
            $table->text('product_summary')->nullable();
            $table->string('whatsapp', 30);
            $table->text('address');
            $table->text('google_maps_url')->nullable();
            $table->string('operational_hours', 150);
            $table->string('tiktok_url', 500)->nullable();
            $table->string('instagram_url', 500)->nullable();
            $table->string('facebook_url', 500)->nullable();
            $table->string('shopee_store_url', 500);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
