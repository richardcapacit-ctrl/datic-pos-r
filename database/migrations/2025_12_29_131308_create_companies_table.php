<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('business_name')->nullable();
            $table->string('ruc')->nullable();

            $table->string('email')->nullable();
            $table->string('phone')->nullable();

            // Facturación electrónica (futuro)
            $table->boolean('fe_enabled')->default(false);
            $table->string('fe_provider')->nullable();

            // Configuración general
            $table->string('base_currency', 3)->default('PYG');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};

