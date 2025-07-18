<?php

// app/Models/CltEmployee.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CltEmployee extends Model
{
    protected $fillable = [
        'nome_completo', 'cpf', 'rg', 'email', 'cargo', 'salario', 'data_admissao',
    ];

    public function documents(){
        return $this->morphMany(Document::class, 'documentable');
    }
}
