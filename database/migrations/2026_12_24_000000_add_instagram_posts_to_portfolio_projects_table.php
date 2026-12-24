<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};
return new class extends Migration {
    public function up(): void {
        Schema::table('portfolio_projects', function (Blueprint $t) {
            $t->json('instagram_posts')->nullable()->after('cover_image');
            $t->string('short_result', 140)->nullable()->after('after_label');
        });
        // Más categorías y campos que el formulario ya no pide; los datos existentes se conservan.
        Schema::table('portfolio_projects', function (Blueprint $t) {
            $t->string('category', 20)->default('web')->change();
            $t->string('industry', 100)->nullable()->change();
            $t->text('challenge')->nullable()->change();
            $t->text('solution')->nullable()->change();
            $t->json('metrics_json')->nullable()->change();
        });
        DB::table('portfolio_projects')->where('category', 'visual')->update(['category' => 'identidad']);
        DB::table('portfolio_projects')->whereNull('short_result')->where('client_name', 'VANT | VENEZUELA (Propio)')
            ->update(['short_result' => 'Ecosistema web + captación por correo y WhatsApp']);
    }
    public function down(): void {
        Schema::table('portfolio_projects', fn (Blueprint $t) => $t->dropColumn(['instagram_posts', 'short_result']));
    }
};
