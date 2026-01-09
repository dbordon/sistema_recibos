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
        Schema::create('receipts', function (Blueprint $table) {
    $table->id();

    $table->foreignId('issuer_id')->constrained()->cascadeOnDelete();
    $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('series_id')->constrained('receipt_series')->restrictOnDelete();

    $table->unsignedInteger('number');
    $table->string('full_number', 30);

    $table->date('receipt_date');
    $table->string('place', 100)->default('Asunción');

    $table->unsignedBigInteger('amount'); // Gs.
    $table->string('amount_words', 255);

    $table->string('received_from', 191);
    $table->string('received_from_ruc', 50)->nullable();

    $table->text('concept');

    $table->enum('payment_method', ['cash','cheque','transfer']);
    $table->string('payment_ref', 100)->nullable();

    $table->enum('status', ['issued','void'])->default('issued');

    $table->uuid('uuid')->unique();
    $table->string('hash', 64)->nullable();

    $table->timestamps();

    $table->unique(['series_id', 'number']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
