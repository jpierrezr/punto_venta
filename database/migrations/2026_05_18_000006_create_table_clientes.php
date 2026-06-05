<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_clientes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('table_empresas')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->nullable()->constrained('table_sucursales')->cascadeOnDelete();
            $table->string('nombre', 180);
            $table->string('tipo_documento', 80)->nullable();
            $table->string('documento', 120)->nullable();
            $table->string('email', 180)->nullable();
            $table->string('telefono', 80)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('tipo_cliente', 100)->nullable();
            $table->boolean('activo')->default(true);
            $table->json('datos_adicionales')->nullable();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_clientes');
    }
};
