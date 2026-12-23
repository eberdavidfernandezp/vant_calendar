<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('service_requests', fn (Blueprint $t) => $t->renameColumn('stripe_session_id', 'gateway_transaction_id'));
        Schema::table('service_requests', fn (Blueprint $t) => $t->enum('payment_gateway', ['mercadopago', 'paypal', 'binance', 'pagomovil', 'efectivo'])->nullable());
    }
    public function down(): void {
        Schema::table('service_requests', fn (Blueprint $t) => $t->dropColumn('payment_gateway'));
        Schema::table('service_requests', fn (Blueprint $t) => $t->renameColumn('gateway_transaction_id', 'stripe_session_id'));
    }
};
