<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('clt_employees', function (Blueprint $table) {
            $table->index('nome_completo');
            $table->index('cpf');
        });

        Schema::table('pj_employees', function (Blueprint $table) {
            $table->index('razao_social');
            $table->index('cnpj');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_tables', function (Blueprint $table) {
            //
        });
    }
};
