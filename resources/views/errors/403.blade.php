<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Negado</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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
    <div class="bg-white p-10 rounded-xl shadow-lg text-center items-center text-black w-120 h-100 font-sans text-[15px] border-[#003838] border-3 shadow-[#001d1a]">
        <div class="mb-[10px]">
            <h1 class="text-7xl text-red-500">403</h1>
            <p class="text-emerald-700 mt-10 text-2xl mb-5">Você não tem permissão para acessar essa página!</p>
            <a href="{{route('home')}}" class="text-white text-2xl bg-[#007069] rounded-2xl w-32 inline-block">Voltar</a>
        </div>
    </div>
</body>
</html>
