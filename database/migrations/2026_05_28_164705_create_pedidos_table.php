<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mesa_id')
                ->constrained('mesas')
                ->onDelete('restrict'); // no eliminar mesa si tiene pedidos

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('restrict'); // el mesero que tomó el pedido

            $table->decimal('total', 8, 2)->default(0);

            $table->enum('estado', [
                'pendiente',
                'en_preparacion',
                'listo',
                'atendido',
                'cancelado',
            ])->default('pendiente');

            $table->text('notas')->nullable(); // instrucciones especiales del mesero

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
