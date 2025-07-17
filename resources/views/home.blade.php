
@extends('layouts.app')


@section('title', 'Página Inicial')


@section('content')


    <div class="mt-6 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-semibold text-gray-700">Atalhos Rápidos</h2>
        <div class="mt-4">
            <a href="{{route('employees.create')}}" class="text-emerald-700 hover:underline">Cadastrar Novo Funcionário</a>
        </div>
    </div>
@endsection
