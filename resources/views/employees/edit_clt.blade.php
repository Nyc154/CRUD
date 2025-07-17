@extends('layouts.app')

@section('title', 'Editar Funcionário CLT')

@section('content')
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-3xl">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Editar Funcionário: <span class="text-emerald-700">{{ $cltEmployee->nome_completo }}</span></h2>

        {{-- O formulário aponta para a rota de UPDATE, usando o método PATCH --}}
        <form action="{{ route('clt_employees.update', $cltEmployee->id) }}" method="POST">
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
                    <label for="nome_completo" class="block text-sm font-medium text-gray-700">Nome Completo</label>
                    {{-- O value usa old() para o caso de erro de validação, ou o valor atual do funcionário --}}
                    <input type="text" name="nome_completo" id="nome_completo" value="{{ old('nome_completo', $cltEmployee->nome_completo) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="cpf" class="block text-sm font-medium text-gray-700">CPF</label>
                    <input type="text" name="cpf" id="cpf" value="{{ old('cpf', $cltEmployee->cpf) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="rg" class="block text-sm font-medium text-gray-700">RG (Opcional)</label>
                    <input type="text" name="rg" id="rg" value="{{ old('rg', $cltEmployee->rg) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email (Opcional)</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $cltEmployee->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                </div>
                <div>
                    <label for="cargo" class="block text-sm font-medium text-gray-700">Cargo</label>
                    <input type="text" name="cargo" id="cargo" value="{{ old('cargo', $cltEmployee->cargo) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="salario" class="block text-sm font-medium text-gray-700">Salário (R$)</label>
                    <input type="number" name="salario" id="salario" step="0.01" value="{{ old('salario', $cltEmployee->salario) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
                <div>
                    <label for="data_admissao" class="block text-sm font-medium text-gray-700">Data de Admissão</label>
                    <input type="date" name="data_admissao" id="data_admissao" value="{{ old('data_admissao', $cltEmployee->data_admissao) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300">Cancelar</a>
                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white font-semibold rounded-lg shadow-md hover:bg-emerald-700">Salvar Alterações</button>
            </div>
        </form>
    </div>
@endsection
