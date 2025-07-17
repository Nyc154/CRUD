@extends('layouts.app')

@section('title', 'Registrar Colaborador')

@section('content')
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-3xl"
         x-data="{ tipo: '{{ old('tipo', 'clt') }}' }">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Registro de Novo Colaborador</h2>

        <div class="flex items-center space-x-6 mb-8 border-b pb-6">
            <label class="flex items-center cursor-pointer">
                <input type="radio" name="tipo" value="clt" x-model="tipo" class="h-4 w-4 text-emerald-600 focus:ring-emerald-500">
                <span class="ml-2 font-medium text-gray-900">Funcionário CLT</span>
            </label>
            <label class="flex items-center cursor-pointer">
                <input type="radio" name="tipo" value="pj" x-model="tipo" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500">
                <span class="ml-2 font-medium text-gray-900">Prestador PJ</span>
            </label>
        </div>

        <div x-show="tipo === 'clt'" x-transition>
            <form action="{{ route('employees.store_clt') }}" method="POST">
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
                <input type="hidden" name="tipo" value="clt">
                <h3 class="text-xl font-semibold mb-4 text-emerald-700">Dados do Funcionário (CLT)</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="nome_completo" class="block text-sm font-medium text-gray-700">Nome Completo</label>
                        <input type="text" name="nome_completo" id="nome_completo" value="{{ old('nome_completo') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                        <input type="text" name="cpf" id="cpf" value="{{ old('cpf') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="rg" class="block text-sm font-medium text-gray-700">RG (Opcional)</label>
                        <input type="text" name="rg" id="rg" value="{{ old('rg') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email (Opcional)</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div>
                        <label for="cargo" class="block text-sm font-medium text-gray-700">Cargo</label>
                        <input type="text" name="cargo" id="cargo" value="{{ old('cargo') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="salario" class="block text-sm font-medium text-gray-700">Salário (R$)</label>
                        <input type="number" name="salario" id="salario" step="0.01" value="{{ old('salario') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de Admissão</label>
                        <input type="date" name="data_admissao" id="data_admissao" value="{{ old('data_admissao') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                </div>

                <div class="mt-8 text-right">
                    <button type="submit" class="px-6 py-2 bg-emerald-600 text-white font-semibold rounded-lg shadow-md hover:bg-emerald-700">Salvar Funcionário CLT</button>
                </div>
            </form>
        </div>

        <div x-show="tipo === 'pj'" x-transition>
            <form action="{{ route('employees.store_pj') }}" method="POST">
                @csrf
                <input type="hidden" name="tipo" value="pj">
                <h3 class="text-xl font-semibold mb-4 text-indigo-700">Dados do Prestador (PJ)</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="razao_social" class="block text-sm font-medium text-gray-700">Razão Social</label>
                        <input type="text" name="razao_social" id="razao_social" value="{{ old('razao_social') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="cnpj" class="block text-sm font-medium text-gray-700">CNPJ</label>
                        <input type="text" name="cnpj" id="cnpj" value="{{ old('cnpj') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="nome_responsavel" class="block text-sm font-medium text-gray-700">Nome do Responsável</label>
                        <input type="text" name="nome_responsavel" id="nome_responsavel" value="{{ old('nome_responsavel') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>
                    <div class="md:col-span-2">
                        <label for="email_contato" class="block text-sm font-medium text-gray-700">Email de Contato</label>
                        <input type="email" name="email_contato" id="email_contato" value="{{ old('email_contato') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div class="md:col-span-2">
                        <label for="descricao_servico" class="block text-sm font-medium text-gray-700">Descrição do Serviço</label>
                        <textarea name="descricao_servico" id="descricao_servico" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm max-h-[100px]" required>{{ old('descricao_servico') }}</textarea>
                    </div>
                    <div>
                        <label for="valor_mensal" class="block text-sm font-medium text-gray-700">Valor Mensal (R$)</label>
                        <input type="number" name="valor_mensal" id="valor_mensal" step="0.01" value="{{ old('valor_mensal') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                    <div>
                        <label for="data_inicio_contrato" class="block text-sm font-medium text-gray-700">Data de Início do Contrato</label>
                        <input type="date" name="data_inicio_contrato" id="data_inicio_contrato" value="{{ old('data_inicio_contrato') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>
                </div>

                <div class="mt-8 text-right">
                    <button type="submit" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700">Salvar Prestador PJ</button>
                </div>
            </form>
        </div>
    </div>
@endsection
