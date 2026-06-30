<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clinics', function (Blueprint $table) {
            $table->string('document_type', 5)->nullable()->after('slug');
            $table->string('document_number', 20)->nullable()->after('document_type');
            $table->string('dv', 5)->nullable()->after('document_number');
            $table->string('regime', 30)->nullable()->after('dv');
            $table->string('economic_activity_code', 10)->nullable()->after('regime');
            $table->string('municipality_code', 10)->nullable()->after('economic_activity_code');
        });
    }

    public function down(): void
    {
        Schema::table('clinics', function (Blueprint $table) {
            $table->dropColumn(['document_type', 'document_number', 'dv', 'regime', 'economic_activity_code', 'municipality_code']);
        });
    }
};
