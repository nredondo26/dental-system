<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreignId('resolution_id')->nullable()->constrained('invoice_resolutions')->nullOnDelete();
            $table->string('document_type', 10)->nullable()->after('resolution_id');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropConstrainedForeignId('resolution_id');
            $table->dropColumn('document_type');
        });
    }
};
