@extends('layouts.app')

@section('title', 'Detalhes do Prestador PJ')

@section('content')
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-4xl mx-auto">

        <div class="border-b pb-4 mb-6">
            <h2 class="text-3xl font-bold text-gray-800">{{ $pjEmployee->razao_social }}</h2>
            <p class="text-lg text-gray-500">Prestador de Serviço (PJ)</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6 mt-6">

            @php
                function info_item($label, $value, $is_full_width = false) {
                    if (empty($value)) return;
                    $width_class = $is_full_width ? 'lg:col-span-3' : 'lg:col-span-1';
                    echo "<div class='py-2 {$width_class}'>";
                    echo "<dt class='text-sm font-medium text-gray-500'>{$label}</dt>";
                    echo "<dd class='mt-1 text-lg text-gray-900 break-words'>{$value}</dd>";
                    echo "</div>";
                }
            @endphp

            {{ info_item('CNPJ', $pjEmployee->cnpj) }}
            {{ info_item('Email de Contato', $pjEmployee->email_contato) }}
            {{ info_item('Nome do Responsável', $pjEmployee->nome_responsavel) }}

            {{ info_item('Valor Mensal', 'R$ ' . number_format($pjEmployee->valor_mensal, 2, ',', '.')) }}
            {{ info_item('Início do Contato', \Carbon\Carbon::parse($pjEmployee->data_inicio_contrato)->format('d/m/Y')) }}
            {{ info_item('Cadastrado em', \Carbon\Carbon::parse($pjEmployee->created_at)->format('d/m/Y')) }}

            {{ info_item('Descrição do Serviço', nl2br(e($pjEmployee->descricao_servico)), true) }}

        </div>

        <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
            <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300">Voltar para a Lista</a>
            <a href="{{ route('pj_employees.edit', $pjEmployee->id) }}" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700">Editar Cadastro</a>
        </div>

    </div>
@endsection
