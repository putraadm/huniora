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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('transaction_categories')->restrictOnDelete();
            $table->foreignId('payment_id')->nullable()->unique()->constrained('payments')->restrictOnDelete();
            $table->foreignId('ticket_id')->nullable()->constrained('tickets')->nullOnDelete();
            $table->foreignId('rental_id')->nullable()->constrained('rental_contracts')->restrictOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->bigInteger('amount');
            $table->date('transaction_date');
            $table->string('description');
            $table->string('vendor', 120)->nullable();
            $table->string('proof_path')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['type', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
