@extends('layouts.app')

@section('title', 'Editar Prestador PJ')

@section('content')
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-3xl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Editar Prestador: <span class="text-indigo-700">{{ $pjEmployee->razao_social }}</span></h2>

        <form action="{{ route('pj_employees.update', $pjEmployee->id) }}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-md" role="alert">
                    <p class="font-bold">Ocorreram alguns erros:</p>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label for="razao_social" class="block text-sm font-medium text-gray-700">Razão Social</label>
                    <input type="text" name="razao_social" id="razao_social" value="{{ old('razao_social', $pjEmployee->razao_social) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="cnpj" class="block text-sm font-medium text-gray-700">CNPJ</label>
                    <input type="text" name="cnpj" id="cnpj" value="{{ old('cnpj', $pjEmployee->cnpj) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="nome_responsavel" class="block text-sm font-medium text-gray-700">Nome do Responsável</label>
                    <input type="text" name="nome_responsavel" id="nome_responsavel" value="{{ old('nome_responsavel', $pjEmployee->nome_responsavel) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="email_contato" class="block text-sm font-medium text-gray-700">Email de Contato</label>
                    <input type="email" name="email_contato" id="email_contato" value="{{ old('email_contato', $pjEmployee->email_contato) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div class="md:col-span-2">
                    <label for="descricao_servico" class="block text-sm font-medium text-gray-700">Descrição do Serviço</label>
                    <textarea name="descricao_servico" id="descricao_servico" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm max-h-[100px] bg-gray-100" required>{{ old('descricao_servico', $pjEmployee->descricao_servico) }}</textarea>
                </div>
                <div>
                    <label for="valor_mensal" class="block text-sm font-medium text-gray-700">Valor Mensal (R$)</label>
                    <input type="number" name="valor_mensal" id="valor_mensal" step="0.01" value="{{ old('valor_mensal', $pjEmployee->valor_mensal) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="data_inicio_contrato" class="block text-sm font-medium text-gray-700">Data de Início do Contrato</label>
                    <input type="date" name="data_inicio_contrato" id="data_inicio_contrato" value="{{ old('data_inicio_contrato', $pjEmployee->data_inicio_contrato) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300">Cancelar</a>
                <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700">Salvar Alterações</button>
            </div>
        </form>
    </div>
@endsection
