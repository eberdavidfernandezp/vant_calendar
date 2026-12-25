<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('service_requests', function (Blueprint $t) {
            $t->string('tax_id_type', 30)->nullable()->after('company_name');
        });
        Schema::table('service_requests', fn (Blueprint $t) => $t->string('company_tax_id', 60)->nullable()->change());
    }
    public function down(): void {
        Schema::table('service_requests', fn (Blueprint $t) => $t->dropColumn('tax_id_type'));
    }
};
