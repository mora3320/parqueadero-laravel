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
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();

            // Datos del vehículo
            $table->string('placa', 10);
            $table->string('tipo', 20); // carro, moto, camioneta
            $table->string('propietario')->nullable();
            $table->text('observaciones')->nullable();

            // Política de eliminación: marcar salida
            $table->timestamp('salida_at')->nullable();

            // Fecha y hora de ingreso automática
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
