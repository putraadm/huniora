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
        Schema::create('rental_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->bigInteger('monthly_price');
            $table->bigInteger('deposit_amount');
            $table->tinyInteger('billing_day');
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending');
            $table->datetime('check_in_date');
            $table->datetime('check_out_date');
            $table->bigInteger('deposit_refunded')->default(0);
            $table->text('deposit_deduction_note');
            $table->text('cancel_reason');
            $table->timestamps();

            $table->index(['tenant_id', 'room_id', 'status', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rental_contracts');
    }
};
