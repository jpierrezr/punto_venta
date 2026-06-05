<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_proveedores', function (Blueprint $table) {
            if (!Schema::hasColumn('table_proveedores', 'documento')) {
                $table->string('documento', 120)->nullable()->after('nombre');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_proveedores', function (Blueprint $table) {
            if (Schema::hasColumn('table_proveedores', 'documento')) {
                $table->dropColumn('documento');
            }
        });
    }
};
