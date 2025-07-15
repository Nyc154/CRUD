{{-- 1. Diz ao Blade para usar o nosso novo layout de autenticação --}}
@extends('layouts.auth')

{{-- 2. Define o título para esta página específica --}}
@section('title', 'Login')

{{-- 3. Coloca todo o conteúdo específico da página dentro da seção 'content' --}}
@section('content')

    @if(auth()->check())

        <div class="bg-white p-10 rounded-xl shadow-lg text-center items-center text-black w-120 h-100 font-sans text-[15px] border-[#003838] border-3 shadow-[#001d1a]">
            <div class="mb-[10px]">
                <h1 class="mb-2">Usuário já logado! {{auth()->user()->name}}</h1>
                {{-- A sua instrução de redirecionar para a home após o login se encaixa aqui --}}
                <a href="{{route('home')}}" class="text-emerald-700">Ir para a tela inicial</a>
                <h1 class="mt-10">Ou realizar o logout</h1>
                <a href="{{route('login.logout')}}" class="text-red-500">Logout</a>
            </div>
        </div>

    @else

        <form method="POST" action="{{route('login.auth')}}">
            @csrf

            <div class="bg-white p-10 rounded-xl shadow-lg text-black w-120 h-100 flex flex-col font-sans text-[15px] border-[#003838] border-3 shadow-[#001d1a]">
                <div class="flex mb-[10px] items-center">
                    <img id="vite-logo" alt="Logo" class="w-[40px] h-[40px] rounded-[10px]">
                    <h1 class="text-2xl ml-2">Gestão de Recursos Humanos</h1>
                </div>

                <label for="email" class="text-[15px] mt-[10px]">Login</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                       class="bg-gray-100 rounded-[10px] mt-2 h-[35px] pl-2 border-gray-500 border-[2px]" required>

                <label for="password" class="mt-[10px] text-[15px]">Senha</label>
                <input type="password" name="password" id="password"
                       class="bg-gray-100 rounded-[10px] mt-2 h-[35px] pl-2 border-gray-500 border-[2px]" required>

                @error('email')
                <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                @enderror

                <div class="flex justify-center mt-10">
                    <button type="submit"
                            class="bg-[#003838] h-[40px] w-[90px] mt-[10px] rounded-[10px] text-white shadow-md shadow-[#001d1a]">
                        Entrar
                    </button>
                </div>

                <div class="flex justify-center mt-[5px]">
                    <p>Não possui uma conta? <a href="{{ route('register.create') }}" class="text-emerald-700">Registrar</a></p>
                </div>
            </div>
        </form>

    @endif

@endsection
