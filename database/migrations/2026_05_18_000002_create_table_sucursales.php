<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_sucursales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained('table_empresas')->cascadeOnDelete();
            $table->string('nombre', 150);
            $table->string('direccion', 255)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->string('ciudad', 120)->nullable();
            $table->string('estado', 80)->nullable();
            $table->boolean('activo')->default(true);
            $table->json('datos_adicionales')->nullable();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_sucursales');
    }
};
