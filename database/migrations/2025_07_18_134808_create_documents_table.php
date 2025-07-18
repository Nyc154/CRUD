<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            // A mágica do polimorfismo! Isso cria duas colunas:
            // - documentable_id (BIGINT): Guarda o ID do funcionário (seja CLT ou PJ).
            // - documentable_type (VARCHAR): Guarda o nome da classe do Model (ex: 'App\Models\CltEmployee').
            $table->morphs('documentable');

            $table->string('title'); // Um título para o documento (ex: "Contrato de Trabalho")
            $table->string('path');  // O caminho do arquivo salvo no disco
            $table->string('original_name'); // O nome original do arquivo que o usuário enviou
            $table->string('mime_type'); // O tipo do arquivo (ex: 'application/pdf')
            $table->unsignedBigInteger('size'); // O tamanho do arquivo em bytes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
