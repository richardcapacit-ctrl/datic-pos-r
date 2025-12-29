<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('currency_code', 3);
            $table->decimal('amount_original', 15, 2);
            $table->decimal('exchange_rate', 15, 6);
            $table->decimal('amount_pyg', 15, 2);

            $table->string('payment_method'); // cash, card, transfer

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_payments');
    }
};
