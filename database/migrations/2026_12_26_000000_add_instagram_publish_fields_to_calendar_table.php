<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('calendar', function (Blueprint $table) {
            $table->string('ig_container_id')->nullable()->after('status');
            $table->string('ig_media_id')->nullable()->after('ig_container_id');
            $table->enum('ig_publish_status', ['none', 'scheduled', 'processing', 'published', 'failed'])->default('none')->after('ig_media_id');
            $table->text('ig_error_message')->nullable()->after('ig_publish_status');
            $table->timestamp('published_at')->nullable()->after('ig_error_message');
        });
    }

    public function down(): void
    {
        Schema::table('calendar', function (Blueprint $table) {
            $table->dropColumn(['ig_container_id', 'ig_media_id', 'ig_publish_status', 'ig_error_message', 'published_at']);
        });
    }
};
