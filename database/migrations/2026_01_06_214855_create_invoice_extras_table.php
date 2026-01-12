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
        Schema::create('invoice_extras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "VAT", "Discount", "Service Fee"
            $table->enum('type', ['fixed', 'percent']); // Fixed ($) or Percent (%)
            $table->decimal('value', 10, 2); // The number user typed (e.g., 10)
            $table->decimal('amount', 10, 2); // The actual calculated money (e.g., $50.00)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_extras');
    }
};
