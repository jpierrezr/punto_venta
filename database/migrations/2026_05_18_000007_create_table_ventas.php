<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Creamos la tabla padre particionada
        DB::statement("
            CREATE TABLE table_ventas (
                id BIGSERIAL NOT NULL,
                empresa_id BIGINT NOT NULL,
                sucursal_id BIGINT NOT NULL,
                usuario_id UUID NOT NULL,
                cliente_id BIGINT NULL,
                documento VARCHAR(120) NULL,
                subtotal DECIMAL(14, 2) DEFAULT 0,
                impuesto DECIMAL(14, 2) DEFAULT 0,
                descuento DECIMAL(14, 2) DEFAULT 0,
                total DECIMAL(14, 2) DEFAULT 0,
                metodo_pago VARCHAR(120) NULL,
                estado_pago VARCHAR(100) DEFAULT 'pendiente',
                tipo_venta VARCHAR(100) DEFAULT 'venta',
                fecha_venta TIMESTAMP NULL,
                observaciones TEXT NULL,
                informacion_adicional JSONB NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                created_by UUID NULL,
                updated_by UUID NULL,
                
                PRIMARY KEY (id, sucursal_id)
            ) PARTITION BY LIST (sucursal_id);
        ");

        // 2. 🌟 CREAMOS LA PARTICIÓN POR DEFECTO (Esto salva los Seeders)
        DB::statement("
            CREATE TABLE table_ventas_default PARTITION OF table_ventas DEFAULT;
        ");

        // 3. Opcional: Creamos la partición fija para la sucursal 1 (la que usa tu seeder)
        DB::statement("
            CREATE TABLE IF NOT EXISTS table_ventas_suc_1 PARTITION OF table_ventas FOR VALUES IN (1);
        ");

        // 4. Agregamos las Llaves Foráneas (FK) a la tabla padre
        Schema::table('table_ventas', function (Blueprint $table) {
            $table->foreign('empresa_id')->references('id')->on('table_empresas')->cascadeOnDelete();
            $table->foreign('sucursal_id')->references('id')->on('table_sucursales')->cascadeOnDelete();
            $table->foreign('usuario_id')->references('id')->on('table_usuarios')->cascadeOnDelete();
            $table->foreign('cliente_id')->references('id')->on('table_clientes')->nullOnDelete();
            
            $table->index(['sucursal_id', 'fecha_venta']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_ventas');
    }
};