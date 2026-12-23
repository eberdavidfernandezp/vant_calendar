<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
return new class extends Migration {
    public function up(): void {
        Schema::create('portfolio_projects', function (Blueprint $t) {
            $t->id();
            $t->string('client_name', 100);
            $t->string('industry', 100);
            $t->enum('category', ['web', 'visual', 'identidad'])->default('web');
            $t->enum('status', ['completed', 'in_progress'])->default('in_progress');
            $t->string('plan_used', 60);
            $t->string('timeframe', 50)->nullable();
            $t->text('challenge');
            $t->text('solution');
            $t->string('before_label', 160)->nullable();
            $t->string('after_label', 160)->nullable();
            $t->json('metrics_json');
            $t->text('client_quote')->nullable();
            $t->string('cover_image')->nullable();
            $t->string('live_url')->nullable();
            $t->integer('sort_order')->default(0);
            $t->boolean('is_public')->default(true);
            $t->timestamps();
        });
        DB::table('portfolio_projects')->insert([
            'client_name' => 'VANT | VENEZUELA (Propio)', 'industry' => 'Agencia / Estudio Creativo', 'plan_used' => 'SISTEMA 360°', 'timeframe' => 'Activo',
            'challenge' => 'Posicionar una nueva marca B2B con estética brutalista minimalista desde cero en Mérida.',
            'solution' => 'Calendario estratégico, 3 pilares (MK/CM/IN) y plataforma web propia.',
            'before_label' => '0 publicaciones / sin presencia digital', 'after_label' => 'Ecosistema web + calendario + captación SMTP/WhatsApp',
            'metrics_json' => json_encode([['label' => 'Piezas/Mes', 'value' => '12–28'], ['label' => 'Enfoque', 'value' => '100% B2B'], ['label' => 'Estado', 'value' => 'Escalando']]),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
    public function down(): void { Schema::dropIfExists('portfolio_projects'); }
};
