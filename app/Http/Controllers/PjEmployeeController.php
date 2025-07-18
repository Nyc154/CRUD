<?php

namespace App\Http\Controllers;

use App\Models\PjEmployee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PjEmployeeController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'razao_social' => 'required|string|max:255',
            'cnpj' => 'required|string|max:18|unique:pj_employees,cnpj',
            'email_contato' => 'required|email|max:255|unique:pj_employees,email_contato',
            'nome_responsavel' => 'nullable|string|max:255',
            'descricao_servico' => 'required|string',
            'valor_mensal' => 'required|numeric|min:0',
            'data_inicio_contrato' => 'required|date',
        ]);

        PjEmployee::create($validatedData);

        return redirect()->route('employees.index')->with('success', 'Prestador PJ cadastrado com sucesso!');
    }

    public function edit(PjEmployee $pjEmployee){
        $pjEmployee->load('documents');
        return view('employees.edit_pj', compact('pjEmployee'));
    }

    public function update(Request $request, PjEmployee $pjEmployee)
    {
        $validatedData = $request->validate([
            'razao_social' => 'required|string|max:255',
            'cnpj' => ['required', 'string', 'max:18', Rule::unique('pj_employees')->ignore($pjEmployee->id)],
            'email_contato' => ['required', 'email', 'max:255', Rule::unique('pj_employees')->ignore($pjEmployee->id)],
            'nome_responsavel' => 'nullable|string|max:255',
            'descricao_servico' => 'required|string',
            'valor_mensal' => 'required|numeric|min:0',
            'data_inicio_contrato' => 'required|date',
        ]);

        $pjEmployee->update($validatedData);

        return redirect()->route('employees.index')->with('success', 'Prestador PJ atualizado com sucesso!');
    }

    public function show(PjEmployee $pjEmployee){
        $pjEmployee->load('documents');
        return view('employees.infos_pj', compact('pjEmployee'));
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
