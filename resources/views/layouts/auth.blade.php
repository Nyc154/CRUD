<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Carrega os assets do Vite --}}
    @vite('resources/css/app.css')
    @vite('resources/js/logo.js')

    {{-- O título será definido por cada página que usar este layout --}}
    <title>@yield('title') - Gestão RH</title>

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

{{-- O corpo da página com o fundo animado --}}
<body class="min-h-screen flex justify-center items-center animate-gradient-x"
      style="background-image: linear-gradient(-45deg, #001d1a, #007069, #003838, #001d1a);
             background-size: 400% 400%;">

{{-- Este é o espaço onde o conteúdo (o formulário de login, por exemplo) será inserido --}}
@yield('content')

</body>
</html>
