<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')->constrained();
            $table->foreignId('branch_id')->constrained();
            $table->foreignId('cash_register_id')->constrained();
            $table->foreignId('user_id')->constrained();

            $table->decimal('total_pyg', 15, 2);
            $table->decimal('discount_pyg', 15, 2)->default(0);

            $table->enum('status', ['paid', 'cancelled'])->default('paid');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
