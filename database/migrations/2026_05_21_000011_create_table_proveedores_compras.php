<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_proveedores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('table_empresas')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->nullable()->constrained('table_sucursales')->cascadeOnDelete();
            $table->string('nombre', 200);
            $table->string('telefono', 120)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('direccion')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });

        Schema::create('table_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('table_empresas')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->constrained('table_sucursales')->cascadeOnDelete();
            $table->foreignId('proveedor_id')->nullable()->constrained('table_proveedores')->nullOnDelete();
            $table->string('documento', 120)->nullable();
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('impuesto', 14, 2)->default(0);
            $table->decimal('descuento', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->string('metodo_pago', 120)->nullable();
            $table->string('estado_pago', 100)->default('pendiente');
            $table->string('tipo_compra', 100)->default('compra');
            $table->dateTime('fecha_compra')->nullable();
            $table->text('observaciones')->nullable();
            $table->json('informacion_adicional')->nullable();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });

        Schema::create('table_compra_detalles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('table_compras')->cascadeOnDelete();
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
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_compra_detalles');
        Schema::dropIfExists('table_compras');
        Schema::dropIfExists('table_proveedores');
    }
};
