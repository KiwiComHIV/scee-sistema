<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipamentoController;

// --- Rotas Abertas ---
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Rotas Protegidas (RF01) ---
// O middleware 'auth' garante que apenas usuários logados acessem estas rotas
Route::middleware(['auth'])->group(function () {
    
    // Painel Principal (RF02)
    Route::get('/painel', [EquipamentoController::class, 'index'])->name('painel');
    
    // Gestão de Equipamentos (CRUD - RF02)
    Route::post('/equipamentos', [EquipamentoController::class, 'store'])->name('equipamentos.store');
    Route::delete('/equipamentos/{id}', [EquipamentoController::class, 'destroy'])->name('equipamentos.destroy');
    
    // Lógica de Empréstimo e Devolução (RF03)
    Route::post('/equipamentos/{id}/emprestar', [EquipamentoController::class, 'emprestar'])->name('equipamentos.emprestar');
    Route::post('/equipamentos/{id}/devolver', [EquipamentoController::class, 'devolver'])->name('equipamentos.devolver');

});