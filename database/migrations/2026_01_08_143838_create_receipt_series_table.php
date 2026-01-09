<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('receipt_series', function (Blueprint $table) {
    $table->id();
    $table->foreignId('issuer_id')->constrained()->cascadeOnDelete();
    $table->string('series', 10)->default('A');
    $table->unsignedInteger('next_number')->default(1);
    $table->string('prefix', 20)->nullable();
    $table->timestamps();

    $table->unique(['issuer_id', 'series']);
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipt_series');
    }
};
