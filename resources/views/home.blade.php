{{-- 1. Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- 2. Define o título da página --}}
@section('title', 'Página Inicial')

{{-- 3. Adiciona o conteúdo específico da home --}}
@section('content')
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Bem-vindo ao Painel!</h1>
        <p class="text-gray-600">
            Este é o conteúdo da sua página inicial. Você pode adicionar dashboards, gráficos, atalhos e outras informações aqui.
        </p>
    </div>

    {{-- Você pode adicionar mais seções aqui --}}
    <div class="mt-6 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-700">Atalhos Rápidos</h2>
        <div class="mt-4">
            <a href="#" class="text-emerald-700 hover:underline">Cadastrar Novo Funcionário</a>
        </div>
    </div>
@endsection
