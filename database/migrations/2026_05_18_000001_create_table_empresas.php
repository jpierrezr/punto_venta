<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->string('rubro', 100)->nullable();
            $table->string('razon_social', 200)->nullable();
            $table->string('tipo_documento', 50)->nullable();
            $table->string('documento', 100)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('telefono', 50)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('ciudad', 120)->nullable();
            $table->string('website', 180)->nullable();
            $table->boolean('activo')->default(true);
            $table->json('configuracion')->nullable();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_empresas');
        
    }
};
