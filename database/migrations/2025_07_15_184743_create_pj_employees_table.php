<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_pj_employees_table.php
    public function up(): void
    {
        Schema::create('pj_employees', function (Blueprint $table) {
            $table->id();
            $table->string('razao_social');
            $table->string('cnpj', 18)->unique();
            $table->string('email_contato')->unique();
            $table->string('nome_responsavel')->nullable();
            $table->text('descricao_servico');
            $table->decimal('valor_mensal', 10, 2);
            $table->date('data_inicio_contrato');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pj_employees');
    }
};
