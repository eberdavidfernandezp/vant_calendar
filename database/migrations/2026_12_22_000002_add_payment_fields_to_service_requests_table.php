<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('service_requests', function (Blueprint $t) {
            $t->string('detected_country', 10)->nullable();
            $t->string('currency', 10)->default('USD');
            $t->decimal('subtotal_amount', 12, 2)->nullable();
            $t->decimal('tax_amount', 12, 2)->default(0);
            $t->decimal('total_amount', 12, 2)->nullable();
            $t->string('payment_method', 30)->nullable();
            $t->string('stripe_session_id', 150)->nullable()->index();
            $t->enum('payment_status', ['pendiente', 'pagado', 'fallido'])->default('pendiente');
        });
    }
    public function down(): void {
        Schema::table('service_requests', fn (Blueprint $t) => $t->dropColumn(['detected_country', 'currency', 'subtotal_amount', 'tax_amount', 'total_amount', 'payment_method', 'stripe_session_id', 'payment_status']));
    }
};
