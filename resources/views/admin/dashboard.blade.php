{{-- Você pode estender um layout principal se tiver um --}}
{{-- @extends('layouts.app') --}}

{{-- @section('content') --}}
    <!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Admin</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; margin: 0; }
        .container { text-align: center; padding: 40px; background-color: white; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        p { color: #555; }
        a { color: #007bff; text-decoration: none; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>
<div class="container">
    <h1>Painel de Controle do Administrador</h1>
    <p>Bem-vindo! Você tem permissão para ver esta página.</p>
    <a href="{{ route('home') }}">Voltar para a Home</a>
</div>
</body>
</html>
{{-- @endsection --}}
