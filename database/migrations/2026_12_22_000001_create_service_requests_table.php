<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('service_requests', function (Blueprint $t) {
            $t->id();
            $t->string('reference_code', 20)->unique();
            $t->enum('client_type', ['persona', 'empresa']);
            $t->enum('plan_selected', ['START', 'PRO', 'PREMIUM']);
            $t->decimal('plan_price_usd', 8, 2);
            $t->string('full_name', 80);
            $t->string('email', 120);
            $t->string('phone', 20);
            $t->string('company_name', 100)->nullable();
            $t->string('company_tax_id', 25)->nullable();
            $t->string('project_goal', 400);
            $t->json('email_payload_snapshot')->nullable();
            $t->boolean('user_email_sent')->default(false);
            $t->boolean('admin_email_sent')->default(false);
            $t->enum('status', ['pendiente', 'contactado', 'en_proceso', 'cerrado'])->default('pendiente');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('service_requests'); }
};
