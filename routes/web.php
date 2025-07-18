<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CltEmployeeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PjEmployeeController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login');
    Route::post('/login', 'auth')->name('login.auth');
    Route::get('/logout', 'logout')->name('login.logout');
});

Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'create')->name('register.create');
    Route::post('/register', 'store')->name('register.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/colaboradores', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/colaboradores/registrar', [EmployeeController::class, 'create'])->name('employees.create');
    Route::post('/colaboradores/clt', [CltEmployeeController::class, 'store'])->name('employees.store_clt');
    Route::post('/colaboradores/pj', [PjEmployeeController::class, 'store'])->name('employees.store_pj');
    Route::get('/colaboradores/pj/{pjEmployee}/editar', [PjEmployeeController::class, 'edit'])->name('pj_employees.edit');
    Route::get('/colaboradores/clt/{cltEmployee}/editar', [CltEmployeeController::class, 'edit'])->name('clt_employees.edit');
    Route::get('/colaboradores/exportar/clt', [EmployeeController::class, 'exportClt'])->name('employees.export_clt');
    Route::get('/colaboradores/exportar/pj', [EmployeeController::class, 'exportPj'])->name('employees.export_pj');
    Route::patch('/colaboradores/clt/{cltEmployee}', [CltEmployeeController::class, 'update'])->name('clt_employees.update');
    Route::patch('/colaboradores/pj/{pjEmployee}', [PjEmployeeController::class, 'update'])->name('pj_employees.update');
    Route::get('/colaboradores/vizualizar/pj/{pjEmployee}', [PjEmployeeController::class, 'show'])->name('pj_employees.show');
    Route::get('/colaboradores/visualizar/clt/{cltEmployee}', [CltEmployeeController::class, 'show'])->name('clt_employees.show');
    Route::post('/colaboradores/clt/{cltEmployee}/documentos', [DocumentController::class, 'storeClt'])->name('clt_employees.documents.store');
    Route::post('/colaboradores/pj/{pjEmployee}/documentos', [DocumentController::class, 'storePj'])->name('pj_employees.documents.store');
    Route::delete('/documentos/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
});

Route::middleware(['can:is-admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
});
