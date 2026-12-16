<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctores', function (Blueprint $table) {
            if (Schema::hasColumn('doctores', 'cedula')) {
                $table->dropColumn('cedula');
            }
            if (Schema::hasColumn('doctores', 'horario')) {
                $table->dropColumn('horario');
            }
            if (! Schema::hasColumn('doctores', 'area')) {
                $table->string('area', 100)->nullable()->after('consultorio');
            }
            if (! Schema::hasColumn('doctores', 'costo_consulta')) {
                $table->decimal('costo_consulta', 10, 2)->nullable()->after('area');
            }
            if (! Schema::hasColumn('doctores', 'telefono')) {
                $table->string('telefono', 50)->nullable()->after('costo_consulta');
            }
        });
    }

    public function down(): void
    {
        Schema::table('doctores', function (Blueprint $table) {
            if (Schema::hasColumn('doctores', 'telefono')) {
                $table->dropColumn('telefono');
            }
            if (Schema::hasColumn('doctores', 'costo_consulta')) {
                $table->dropColumn('costo_consulta');
            }
            if (Schema::hasColumn('doctores', 'area')) {
                $table->dropColumn('area');
            }
            if (! Schema::hasColumn('doctores', 'cedula')) {
                $table->string('cedula', 50)->nullable()->after('consultorio');
            }
            if (! Schema::hasColumn('doctores', 'horario')) {
                $table->string('horario', 100)->nullable()->after('cedula');
            }
        });
    }
};
