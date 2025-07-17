<?php

namespace App\Exports;

use App\Models\CltEmployee;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class CltEmployeesExport implements FromQuery, WithHeadings
{
    use Exportable;

    // Este método define a consulta ao banco para buscar os dados.
    public function query()
    {
        return CltEmployee::query()->select('nome_completo', 'cpf', 'email', 'cargo', 'salario', 'data_admissao');
    }

    // Este método define os nomes dos cabeçalhos das colunas na planilha.
    public function headings(): array
    {
        return [
            'Nome Completo',
            'CPF',
            'Email',
            'Cargo',
            'Salário',
            'Data de Admissão',
        ];
    }
}
