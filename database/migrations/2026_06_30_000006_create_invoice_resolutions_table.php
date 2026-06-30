<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_resolutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained()->cascadeOnDelete();
            $table->string('prefix', 10);
            $table->bigInteger('start_number');
            $table->bigInteger('end_number');
            $table->bigInteger('current_number')->default(0);
            $table->date('resolution_date');
            $table->date('from_date');
            $table->date('to_date');
            $table->string('technical_key', 100)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_resolutions');
    }
};
