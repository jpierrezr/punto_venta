<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_venta_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('venta_id'); // BIGINT puro para heredar del BIGSERIAL del padre
            $table->foreignId('sucursal_id')->constrained('table_sucursales')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('table_productos')->cascadeOnDelete();
            $table->string('nombre_producto', 200);
            $table->string('sku', 100)->nullable();
            $table->integer('cantidad')->default(1);
            $table->decimal('precio_unitario', 14, 2)->default(0);
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('impuesto', 14, 2)->default(0);
            $table->decimal('descuento', 14, 2)->default(0);
            $table->string('lote', 100)->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->jsonb('meta')->nullable(); 
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });

        // Vinculación compuesta perfecta contra el índice compuesto de ventas
        DB::statement("
            ALTER TABLE table_venta_detalles
            ADD CONSTRAINT fk_detalles_venta_padre
            FOREIGN KEY (venta_id, sucursal_id) 
            REFERENCES table_ventas (id, sucursal_id) 
            ON DELETE CASCADE;
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('table_venta_detalles');
    }
};