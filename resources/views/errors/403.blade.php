@extends('layouts.auth')


@section('title', 'Login')


@section('content')

    <div class="bg-white p-10 rounded-xl shadow-lg text-center items-center text-black w-120 h-100 font-sans text-[15px] border-[#003838] border-3 shadow-[#001d1a]">
        <div class="mb-[10px]">
            <h1 class="text-7xl text-red-500">403</h1>
            <p class="text-emerald-700 mt-10 text-2xl mb-5">Você não tem permissão para acessar essa página!</p>
            <a href="{{route('home')}}" class="text-white text-2xl bg-[#007069] rounded-2xl w-32 inline-block">Voltar</a>
        </div>
    </div>
@endsection
