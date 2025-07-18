<?php

// app/Models/PjEmployee.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PjEmployee extends Model
{
    protected $fillable = [
        'razao_social', 'cnpj', 'email_contato', 'nome_responsavel',
        'descricao_servico', 'valor_mensal', 'data_inicio_contrato',
    ];

    public function documents(){
        return $this->morphMany(Document::class, 'documentable');
    }
}
