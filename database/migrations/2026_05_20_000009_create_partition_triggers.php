<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1. Eliminamos CUALQUIER trigger viejo de la arquitectura antigua para que no estorben
        DB::unprepared("
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_trigger WHERE tgname = 'tr_partition_insert_table_productos') THEN
                    DROP TRIGGER IF EXISTS tr_partition_insert_table_productos ON table_productos;
                END IF;
                IF EXISTS (SELECT 1 FROM pg_trigger WHERE tgname = 'tr_partition_insert_table_clientes') THEN
                    DROP TRIGGER IF EXISTS tr_partition_insert_table_clientes ON table_clientes;
                END IF;
                IF EXISTS (SELECT 1 FROM pg_trigger WHERE tgname = 'tr_partition_insert_table_ventas') THEN
                    DROP TRIGGER IF EXISTS tr_partition_insert_table_ventas ON table_ventas;
                END IF;
                IF EXISTS (SELECT 1 FROM pg_trigger WHERE tgname = 'tr_partition_insert_table_venta_detalles') THEN
                    DROP TRIGGER IF EXISTS tr_partition_insert_table_venta_detalles ON table_venta_detalles;
                END IF;
                IF EXISTS (SELECT 1 FROM pg_trigger WHERE tgname = 'tr_partition_insert_table_usuarios') THEN
                    DROP TRIGGER IF EXISTS tr_partition_insert_table_usuarios ON table_usuarios;
                END IF;
            END$$;
            
            -- Borramos la función antigua del sistema
            DROP FUNCTION IF EXISTS create_partition_and_insert();
        ");

        // 2. Registramos la función MODERNA para particionamiento declarativo
        DB::unprepared("
            CREATE OR REPLACE FUNCTION create_partition_and_insert_generic()
            RETURNS trigger AS $$
            DECLARE
                partition_name text;
            BEGIN
                IF NEW.sucursal_id IS NULL THEN
                    RETURN NEW;
                END IF;

                partition_name := TG_TABLE_NAME || '_suc_' || NEW.sucursal_id;

                IF NOT EXISTS (SELECT 1 FROM pg_class WHERE relname = partition_name) THEN
                    BEGIN
                        EXECUTE format(
                            'CREATE TABLE %I PARTITION OF %I FOR VALUES IN (%L)', 
                            partition_name, TG_TABLE_NAME, NEW.sucursal_id
                        );
                    EXCEPTION 
                        WHEN duplicate_table THEN 
                            NULL; 
                    END;
                END IF;

                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ");
    }

    public function down(): void
    {
        DB::statement("DROP FUNCTION IF EXISTS create_partition_and_insert_generic();");
    }
};