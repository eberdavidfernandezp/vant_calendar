<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('date', function (Blueprint $table) {
            $table->id('id_date');
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');
            $table->unsignedTinyInteger('day');
            $table->time('hour');
        });

        Schema::create('copy', function (Blueprint $table) {
            $table->id('id_copy');
            $table->text('copy');
        });

        Schema::create('cta', function (Blueprint $table) {
            $table->id('id_cta');
            $table->text('cta_txt');
        });

        Schema::create('feed', function (Blueprint $table) {
            $table->id('id_feed');
            $table->text('feed_txt');
        });

        Schema::create('social_media', function (Blueprint $table) {
            $table->id('id_sm');
            foreach (['instagram', 'tiktok', 'x', 'linkedin', 'facebook'] as $red) {
                $table->string($red, 20)->default('');
            }
        });

        Schema::create('media_resource', function (Blueprint $table) {
            $table->id('id_mr');
            foreach (['reel', 'carrusel', 'static_post', 'storie'] as $tipo) {
                $table->boolean($tipo)->default(false);
            }
        });

        Schema::create('content_type', function (Blueprint $table) {
            $table->id('id_type');
            foreach (['community', 'marketing', 'institutional'] as $tipo) {
                $table->boolean($tipo)->default(false);
            }
        });

        Schema::create('mockup', function (Blueprint $table) {
            $table->id('id_mockup');
            $table->string('mockup')->default('');
        });

        Schema::create('calendar', function (Blueprint $table) {
            $table->id('id_calendar');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('id_date')->constrained('date', 'id_date');
            $table->foreignId('id_copy')->constrained('copy', 'id_copy');
            $table->foreignId('id_cta')->constrained('cta', 'id_cta');
            $table->foreignId('id_feed')->constrained('feed', 'id_feed');
            $table->foreignId('id_social_m')->constrained('social_media', 'id_sm');
            $table->foreignId('id_mr')->constrained('media_resource', 'id_mr');
            $table->foreignId('id_content_type')->constrained('content_type', 'id_type');
            $table->foreignId('id_mockup')->constrained('mockup', 'id_mockup');
            $table->string('status', 20)->default('en_proceso');
        });
    }

    public function down(): void
    {
        foreach (['calendar', 'mockup', 'content_type', 'media_resource', 'social_media', 'feed', 'cta', 'copy', 'date'] as $tabla) {
            Schema::dropIfExists($tabla);
        }
    }
};
