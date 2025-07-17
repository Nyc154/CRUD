@extends('layouts.app')

@section('title', 'Detalhes do Funcionário CLT')

@section('content')
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-4xl mx-auto">

        <div class="border-b pb-4 mb-6">
            <h2 class="text-3xl font-bold text-gray-800">{{ $cltEmployee->nome_completo }}</h2>
            <p class="text-lg text-gray-500">Funcionário (CLT)</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6 mt-6">

            @php
                function info_item($label, $value) {
                    if (empty($value)) return;
                    echo "<div class='py-2'>";
                    echo "<dt class='text-sm font-medium text-gray-500'>{$label}</dt>";
                    echo "<dd class='mt-1 text-lg text-gray-900 break-words'>{$value}</dd>";
                    echo "</div>";
                }
            @endphp

            {{ info_item('CPF', $cltEmployee->cpf) }}
            {{ info_item('RG', $cltEmployee->rg) }}
            {{ info_item('Email', $cltEmployee->email) }}

            {{ info_item('Cargo', $cltEmployee->cargo) }}
            {{ info_item('Salário', 'R$ ' . number_format($cltEmployee->salario, 2, ',', '.')) }}
            {{ info_item('Data de Admissão', \Carbon\Carbon::parse($cltEmployee->data_admissao)->format('d/m/Y')) }}

        </div>

        <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
            <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300">Voltar para a Lista</a>
            <a href="{{ route('clt_employees.edit', $cltEmployee->id) }}" class="px-6 py-2 bg-emerald-600 text-white font-semibold rounded-lg shadow-md hover:bg-emerald-700">Editar Cadastro</a>
        </div>

    </div>
@endsection
