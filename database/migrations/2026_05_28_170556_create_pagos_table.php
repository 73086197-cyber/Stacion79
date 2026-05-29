<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pedido_id')
                ->constrained('pedidos')
                ->onDelete('cascade');

            $table->enum('metodo_pago', [
                'qr',           // Yape / Plin
                'transferencia', // transferencia bancaria
                'efectivo',
            ]);

            $table->decimal('monto', 8, 2);

            $table->boolean('confirmado')->default(false);

            // Usuario (mesero) que confirmó el pago manualmente
            $table->foreignId('confirmado_por')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->timestamp('fecha_pago')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};