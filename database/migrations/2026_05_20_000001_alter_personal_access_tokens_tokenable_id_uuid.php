<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Convert tokenable_id to UUID/char(36) depending on the database platform
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if (!Schema::hasTable('personal_access_tokens')) {
            return;
        }

        if ($driver === 'pgsql') {
            // Postgres: change to varchar(36) (text) — safer conversion from bigint
            DB::statement("ALTER TABLE personal_access_tokens ALTER COLUMN tokenable_id TYPE varchar(36) USING tokenable_id::text;");
        } elseif ($driver === 'mysql' || $driver === 'sqlite') {
            // MySQL / SQLite: change to CHAR(36)
            // Use schema builder where possible
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->char('tokenable_id', 36)->change();
            });
        } else {
            // Fallback: try char(36)
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->char('tokenable_id', 36)->change();
            });
        }
    }

    public function down(): void
    {
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");

        if (!Schema::hasTable('personal_access_tokens')) {
            return;
        }

        if ($driver === 'pgsql') {
            // Attempt to cast back to bigint (may fail if UUIDs are not numeric)
            DB::statement("ALTER TABLE personal_access_tokens ALTER COLUMN tokenable_id TYPE bigint USING tokenable_id::bigint;");
        } elseif ($driver === 'mysql' || $driver === 'sqlite') {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->bigInteger('tokenable_id')->change();
            });
        } else {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->bigInteger('tokenable_id')->change();
            });
        }
    } 
};
