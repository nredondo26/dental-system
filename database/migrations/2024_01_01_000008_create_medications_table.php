<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_id')->constrained()->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('generic_name')->nullable();
            $table->string('presentation')->nullable();
            $table->string('category')->nullable();
            $table->string('unit')->default('pzas');
            $table->decimal('unit_cost', 10, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->foreignId('medication_id')->nullable()->after('prescription_id')->constrained()->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropForeign(['medication_id']);
            $table->dropColumn('medication_id');
        });
        Schema::dropIfExists('medications');
    }
};
