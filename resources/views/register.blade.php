<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    @vite('resources/js/logo.js')

    <title>Registro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer utilities {
            @keyframes gradient-x {
                0%, 100% {
                    background-position: 0% 50%;
                }
                50% {
                    background-position: 100% 50%;
                }
            }

            .animate-gradient-x {
                background-size: 400% 400%;
                animation: gradient-x 15s ease infinite;
            }
        }
    </style>
</head>

<body class="min-h-screen flex justify-center items-center animate-gradient-x"
      style="background-image: linear-gradient(-45deg, #001d1a, #007069, #003838, #001d1a);
             background-size: 400% 400%;">

@if(auth()->check())

    <div class="bg-white p-10 rounded-xl shadow-lg text-center items-center text-black w-120 h-100 font-sans text-[15px] border-[#003838] border-3 shadow-[#001d1a]">
        <div class="mb-[10px]">
            <h1 class="mb-2">Usuário já logado! {{auth()->user()->name}}</h1>
            <a href="{{route('home')}}" class="text-emerald-700">Ir para a tela inicial</a>
            <h1 class="mt-10">Ou realizar o logout</h1>
            <a href="{{route('login.logout')}}" class="text-red-500">Logout</a>
        </div>
    </div>

@else

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="bg-white p-10 rounded-xl shadow-lg text-black w-120 h-auto flex flex-col font-sans text-[15px] border-[#003838] border-3 shadow-[#001d1a]">
            <div class="flex mb-[10px]">
                <img id="vite-logo" alt="Logo" class="w-[40px] h-[40px] rounded-[10px]">
                <h1 class="text-2xl ml-2">Registro de Usuário</h1>
            </div>

            <label for="name" class="text-[15px] mt-[10px]">Nome</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}"
                   class="bg-gray-100 rounded-[10px] mt-2 h-[35px] pl-2 border-gray-500 border-[2px]" required>

            <label for="email" class="text-[15px] mt-[10px]">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}"
                   class="bg-gray-100 rounded-[10px] mt-2 h-[35px] pl-2 border-gray-500 border-[2px]" required>

            <label for="password" class="mt-[10px] text-[15px]">Senha</label>
            <input type="password" name="password" id="password"
                   class="bg-gray-100 rounded-[10px] mt-2 h-[35px] pl-2 border-gray-500 border-[2px]" required>

            <label for="password_confirmation" class="mt-[10px] text-[15px]">Repetir Senha</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                   class="bg-gray-100 rounded-[10px] mt-2 h-[35px] pl-2 border-gray-500 border-[2px]" required>

            @if ($errors->any())
                <div class="text-red-500 text-sm mt-2">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-center mt-10">
                <button type="submit"
                        class="bg-[#003838] h-[40px] w-[100px] mt-[10px] rounded-[10px] text-white shadow-md shadow-[#001d1a]">
                    Registrar
                </button>
            </div>
        </div>
    </form>

@endif

</body>
</html>
