<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('table_empresas')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->nullable()->constrained('table_sucursales')->cascadeOnDelete();
            $table->string('sku', 100)->nullable();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->string('categoria', 120)->nullable();
            $table->string('marca', 120)->nullable();
            $table->string('unidad_medida', 80)->nullable();
            $table->decimal('precio_costo', 14, 2)->default(0);
            $table->decimal('precio_venta', 14, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->integer('stock_minimo')->default(0);
            $table->string('lote', 100)->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->json('atributos')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_productos');
    }
};
