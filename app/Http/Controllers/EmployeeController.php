<?php

namespace App\Http\Controllers;

use App\Models\CltEmployee;
use App\Models\PjEmployee;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CltEmployeesExport;
use App\Exports\PjEmployeesExport;

class EmployeeController extends Controller
{
    /**
     * Mostra o formulário para criar um novo colaborador (com o seletor CLT/PJ).
     */
    public function create()
    {
        return view('employees.create');
    }

    public function index()
    {
        // Busca todos os CLTs
        $clt_employees = CltEmployee::select('id', 'nome_completo as nome', 'cpf as documento', 'created_at')->get()->map(function ($item) {
            $item->tipo = 'CLT';
            return $item;
        });

        // Busca todos os PJs
        $pj_employees = PjEmployee::select('id', 'razao_social as nome', 'cnpj as documento', 'created_at')->get()->map(function ($item) {
            $item->tipo = 'PJ';
            return $item;
        });

        // Junta as duas coleções, ordena pela data de criação
        $colaboradores = $clt_employees->concat($pj_employees)->sortByDesc('created_at');

        return view('employees.index', compact('colaboradores'));
    }

    public function exportClt()
    {
        return Excel::download(new CltEmployeesExport, 'funcionarios_clt.xlsx');
    }

    /**
     * Inicia o download de uma planilha com os prestadores PJ.
     */
    public function exportPj()
    {
        return Excel::download(new PjEmployeesExport, 'prestadores_pj.xlsx');
    }
}
