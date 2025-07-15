<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    @vite('resources/css/app.css')
    @vite('resources/js/logo.js')


    <title>@yield('title', 'Andermatt')</title>


    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">


<header class="bg-[#003838] shadow-md">
    <nav class="container mx-auto px-4 py-2 flex justify-between items-center">

        <a href="{{ route('home') }}" class="flex items-center">
            <img id="vite-logo" alt="Logo" class="w-10 h-10 rounded-lg">
            <span class="text-white text-xl ml-3 font-semibold">Andermatt</span>
        </a>

        <div class="flex items-center space-x-4">
            <a href="{{ route('home') }}" class="text-gray-200 hover:text-white">Início</a>
            <a href="{{route('employees.index')}}" class="text-gray-200 hover:text-white">Funcionários</a>
            <a href="#" class="text-gray-200 hover:text-white">Relatórios</a>

            <div class="text-white">
                <span>Olá, {{ auth()->user()->name }}</span>
                <a href="{{ route('login.logout') }}" class="ml-4 text-red-300 hover:text-red-500 font-bold">[Sair]</a>
            </div>
        </div>
    </nav>
</header>

<main class="flex-grow flex items-center justify-center p-4">
    @yield('content')
</main>

<footer class="bg-gray-200 text-center text-sm p-4 mt-8">
    &copy; {{ date('Y') }} Andermatt. Todos os direitos reservados.
</footer>

</body>
</html>
