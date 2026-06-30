<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('document_type', 5)->nullable()->after('code');
            $table->string('document_number', 20)->nullable()->after('document_type');
            $table->string('dv', 5)->nullable()->after('document_number');
            $table->string('regime', 30)->nullable()->after('dv');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['document_type', 'document_number', 'dv', 'regime']);
        });
    }
};
