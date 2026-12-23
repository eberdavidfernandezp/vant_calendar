<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_links', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nombre de la placa (ej. "Placa VANT 01")
            $table->string('slug')->unique(); // Identificador único (ej. "vant-01")
            $table->string('fixed_url')->unique(); // URL fija completa guardada en BD (ej. "https://tudominio.com/q/vant-01")
            $table->text('target_url'); // URL dinámica editable a donde redirige
            $table->unsignedBigInteger('clicks_count')->default(0); // Contador de escaneos
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_links');
    }
};