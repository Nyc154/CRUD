<?php

namespace App\Exports;

use App\Models\PjEmployee;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\Exportable;

class PjEmployeesExport implements FromQuery, WithHeadings
{
    use Exportable;

    public function query()
    {
        return PjEmployee::query()->select('razao_social', 'cnpj', 'email_contato', 'nome_responsavel', 'valor_mensal', 'data_inicio_contrato');
    }

    public function headings(): array
    {
        return [
            'Razão Social',
            'CNPJ',
            'Email de Contato',
            'Responsável',
            'Valor Mensal',
            'Início do Contrato',
        ];
    }
}
