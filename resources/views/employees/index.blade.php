@extends('layouts.app')

@section('title', 'Lista de Colaboradores')

@section('content')
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 rounded-md shadow-md" role="alert">
                <p class="font-bold">Sucesso!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white p-6 md:p-8 rounded-xl shadow-lg">

            <div class="flex flex-col md:flex-row justify-between items-center border-b pb-4 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-4 md:mb-0">
                    Lista de Colaboradores
                </h1>
                <div class="flex items-center space-x-2">
                    <a href="{{ route('employees.export_clt') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg shadow-sm hover:bg-gray-50">Exportar CLT</a>
                    <a href="{{ route('employees.export_pj') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg shadow-sm hover:bg-gray-50">Exportar PJ</a>
                    <a href="{{ route('employees.create') }}" class="inline-flex items-center px-5 py-2 bg-emerald-600 text-white font-semibold rounded-lg shadow-md hover:bg-emerald-700">Adicionar Novo</a>
                </div>
            </div>

            <div class="flex items-center space-x-4 mb-4">
                <form action="{{ route('employees.index') }}" method="GET" class="flex-grow">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
                        </div>
                        <input type="text" name="search" placeholder="Buscar por nome ou documento..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-emerald-500" value="{{ request('search') }}">
                    </div>
                </form>
                @if (request('search'))
                    <a href="{{ route('employees.index') }}" class="flex-shrink-0 text-sm text-gray-600 hover:text-gray-900 underline">
                        Limpar Busca
                    </a>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome / Razão Social</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Documento</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data de Cadastro</th>
                        <th scope="col" class="relative px-6 py-3"><span class="sr-only">Ações</span></th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse ($colaboradores as $colaborador)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ $colaborador->tipo == 'CLT' ? route('clt_employees.show', $colaborador->id) : route('pj_employees.show', $colaborador->id) }}" class="text-sm font-medium text-gray-900 hover:text-emerald-700">{{ $colaborador->nome }}</a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-700">{{ $colaborador->documento }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($colaborador->tipo == 'CLT')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-emerald-100 text-emerald-800">CLT</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">PJ</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($colaborador->created_at)->format('d/m/Y') }}</div>
                            </td>
                            {{-- CÓDIGO CORRIGIDO --}}
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-4">
                                @if($colaborador->tipo == 'CLT')
                                    <a href="{{ route('clt_employees.show', $colaborador->id) }}" class="text-emerald-600 hover:text-emerald-900">
                                        Exibir
                                    </a>
                                    <a href="{{ route('clt_employees.edit', $colaborador->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                        Editar
                                    </a>
                                @else
                                    <a href="{{ route('pj_employees.show', $colaborador->id) }}" class="text-emerald-600 hover:text-emerald-900">
                                        Exibir
                                    </a>
                                    <a href="{{ route('pj_employees.edit', $colaborador->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                        Editar
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <p class="font-medium">Nenhum colaborador encontrado.</p>
                                    @if(request('search'))
                                        <p class="text-sm mt-1">Tente refinar sua busca ou <a href="{{ route('employees.index') }}" class="text-emerald-600 underline">limpar o filtro</a>.</p>
                                    @else
                                        <p class="text-sm mt-1">Clique em "Adicionar Novo" para começar.</p>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
