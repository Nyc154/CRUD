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
    public function create()
    {
        return view('employees.create');
    }

    // app/Http/Controllers/EmployeeController.php

    public function index(Request $request)
    {
        $search = $request->query('search');

        // --- Busca de CLTs (sem filtro de status) ---
        $cltQuery = CltEmployee::select('id', 'nome_completo as nome', 'cpf as documento', 'created_at');

        if ($search) {
            $cltQuery->where(function ($query) use ($search) {
                $query->where('nome_completo', 'like', "%{$search}%")
                    ->orWhere('cpf', 'like', "%{$search}%");
            });
        }

        $clt_employees = $cltQuery->get()->map(function ($item) {
            $item->tipo = 'CLT';
            return $item;
        });

        // --- Busca de PJs (sem filtro de status) ---
        $pjQuery = PjEmployee::select('id', 'razao_social as nome', 'cnpj as documento', 'created_at');

        if ($search) {
            $pjQuery->where(function ($query) use ($search) {
                $query->where('razao_social', 'like', "%{$search}%")
                    ->orWhere('cnpj', 'like', "%{$search}%");
            });
        }

        $pj_employees = $pjQuery->get()->map(function ($item) {
            $item->tipo = 'PJ';
            return $item;
        });

        // --- Combina os resultados ---
        $colaboradores = $clt_employees->concat($pj_employees)->sortByDesc('created_at');

        return view('employees.index', compact('colaboradores'));
    }

    public function exportClt()
    {
        return Excel::download(new CltEmployeesExport, 'funcionarios_clt.xlsx');
    }

    public function exportPj()
    {
        return Excel::download(new PjEmployeesExport, 'prestadores_pj.csv');
    }
}
