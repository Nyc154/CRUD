<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Mostra o painel de controle do administrador.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        // Este método simplesmente retorna a view do painel de admin.
        // Você pode passar dados para a view se precisar, por exemplo:
        // $users = User::count();
        // return view('admin.dashboard', ['userCount' => $users]);

        return view('admin.dashboard');
    }
}
