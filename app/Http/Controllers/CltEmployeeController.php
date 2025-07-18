<?php

namespace App\Http\Controllers;

use App\Models\CltEmployee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CltEmployeeController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nome_completo' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:clt_employees,cpf',
            'rg' => 'nullable|string|max:12|unique:clt_employees,rg',
            'email' => 'nullable|email|max:255|unique:clt_employees,email',
            'cargo' => 'required|string|max:255',
            'salario' => 'required|numeric|min:0',
            'data_admissao' => 'required|date',
        ]);

        CltEmployee::create($validatedData);

        return redirect()->route('employees.index')->with('success', 'Funcionário CLT cadastrado com sucesso!');
    }

    public function edit(CltEmployee $cltEmployee)
    {

        $cltEmployee->load('documents');
        return view('employees.edit_clt', compact('cltEmployee'));

    }

    public function update(Request $request, CltEmployee $cltEmployee)
    {
        $validatedData = $request->validate([
            'nome_completo' => 'required|string|max:255',
            'cpf' => ['required', 'string', 'max:14', Rule::unique('clt_employees')->ignore($cltEmployee->id)],
            'rg' => ['nullable', 'string', 'max:12', Rule::unique('clt_employees')->ignore($cltEmployee->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('clt_employees')->ignore($cltEmployee->id)],
            'cargo' => 'required|string|max:255',
            'salario' => 'required|numeric|min:0',
            'data_admissao' => 'required|date',
        ]);

        $cltEmployee->update($validatedData);

        return redirect()->route('employees.index')->with('success', 'Funcionário CLT atualizado com sucesso!');
    }

    public function show(CltEmployee $cltEmployee){
        $cltEmployee->load('documents');
        return view('employees.infos_clt', compact('cltEmployee'));
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
