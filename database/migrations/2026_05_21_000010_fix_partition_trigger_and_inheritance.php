<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// 🌟 EL RETURN DEBE ESTAR SÍ O SÍ AL PRINCIPIO:
return new class extends Migration {
    
    public function up(): void
    {
        DB::unprepared("
            CREATE OR REPLACE FUNCTION create_partition_and_insert_generic()
            RETURNS trigger AS $$
            DECLARE
                partition_name text;
            BEGIN
                if NEW.sucursal_id IS NULL THEN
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