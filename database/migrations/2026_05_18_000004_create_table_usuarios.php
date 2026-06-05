<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_usuarios', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('empresa_id')->constrained('table_empresas')->cascadeOnDelete();
            $table->foreignId('sucursal_id')->nullable()->constrained('table_sucursales')->cascadeOnDelete();
            $table->foreignId('rol_id')->nullable()->constrained('table_roles_permisos')->nullOnDelete();
            $table->string('nombre', 150);
            $table->string('email', 180)->unique();
            $table->string('telefono', 50)->nullable();
            $table->string('password');
            $table->string('cargo', 120)->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->uuid('created_by')->nullable();
            $table->uuid('updated_by')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_usuarios');
    }
};
