@extends('layouts.app')

@section('title', 'Detalhes do Prestador PJ')

@section('content')

    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-xl shadow-lg">

                <div class="border-b pb-4 mb-6">
                    <h2 class="text-3xl font-bold text-gray-800">{{ $pjEmployee->razao_social }}</h2>
                    <p class="text-lg text-gray-500">Prestador de Serviço (PJ)</p>
                </div>

                <dl class="grid grid-cols-1 md:grid-cols-6 gap-x-6 gap-y-8 mt-6">
                    <div class="md:col-span-3">
                        <dt class="text-sm font-medium text-gray-500">CNPJ</dt>
                        <dd class="mt-1 text-lg text-gray-900">{{ $pjEmployee->cnpj }}</dd>
                    </div>

                    <div class="md:col-span-3">
                        <dt class="text-sm font-medium text-gray-500">Nome do Responsável</dt>
                        <dd class="mt-1 text-lg text-gray-900">{{ $pjEmployee->nome_responsavel ?? 'Não informado' }}</dd>
                    </div>

                    <div class="md:col-span-6">
                        <dt class="text-sm font-medium text-gray-500">Email de Contato</dt>
                        <dd class="mt-1 text-lg text-gray-900 break-all">{{ $pjEmployee->email_contato }}</dd>
                    </div>

                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Valor Mensal</dt>
                        <dd class="mt-1 text-lg text-gray-900">R$ {{ number_format($pjEmployee->valor_mensal, 2, ',', '.') }}</dd>
                    </div>

                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Início do Contrato</dt>
                        <dd class="mt-1 text-lg text-gray-900">{{ \Carbon\Carbon::parse($pjEmployee->data_inicio_contrato)->format('d/m/Y') }}</dd>
                    </div>

                    <div class="md:col-span-2">
                        <dt class="text-sm font-medium text-gray-500">Cadastrado em</dt>
                        <dd class="mt-1 text-lg text-gray-900">{{ \Carbon\Carbon::parse($pjEmployee->created_at)->format('d/m/Y') }}</dd>
                    </div>

                    <div class="md:col-span-6">
                        <dt class="text-sm font-medium text-gray-500">Descrição do Serviço</dt>
                        <dd class="mt-1 text-lg text-gray-900 whitespace-pre-wrap">{{ $pjEmployee->descricao_servico }}</dd>
                    </div>
                </dl>

                <div class="mt-8 pt-6 border-t flex justify-end space-x-4">
                    <a href="{{ route('employees.index') }}" class="px-6 py-2 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300">Voltar para a Lista</a>
                    <a href="{{ route('pj_employees.edit', $pjEmployee->id) }}" class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700">Editar Cadastro</a>
                </div>
            </div>


            <div class="lg:col-span-1 bg-white p-6 md:p-8 rounded-xl shadow-lg">

                <h3 class="text-xl font-semibold text-gray-800 mb-4">Documentos Anexados</h3>

                <form action="{{ route('pj_employees.documents.store', $pjEmployee->id) }}" method="POST" enctype="multipart/form-data" class="bg-gray-50 p-4 rounded-lg">
                    @csrf
                    <div class="space-y-4">
                        <input type="text" name="titulo" placeholder="Título do Documento" class="w-full rounded-md border-gray-300" required>
                        <input type="file" name="documento" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" required>
                        <button type="submit" class="w-full px-4 py-2 bg-gray-800 text-white font-semibold rounded-lg hover:bg-black">Anexar</button>
                    </div>
                </form>

                <ul class="mt-6 space-y-3">
                    @forelse ($pjEmployee->documents as $document)
                        <li class="flex justify-between items-center bg-gray-50 p-3 rounded-md border">
                            <a href="{{ Storage::url($document->path) }}" target="_blank" class="text-indigo-600 hover:underline font-medium truncate pr-4 text-sm">
                                {{ $document->title }}
                            </a>
                            <form action="{{ route('documents.destroy', $document->id) }}" method="POST" onsubmit="return confirm('Tem certeza?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-semibold">Excluir</button>
                            </form>
                        </li>
                    @empty
                        <li class="text-center text-gray-500 py-4">Nenhum documento anexado.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection
