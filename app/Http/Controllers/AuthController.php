<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Exibe a tela de login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Processa o formulário de login
    public function login(Request $request)
    {
        // Validação simples dos campos
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        // Busca o usuário no banco pelo login e senha (texto simples)
        $user = User::where('login', $request->login)
            ->where('password', $request->password)
            ->first();

        if ($user) {
            // Autentica o usuário manualmente na sessão
            Auth::login($user);
            return redirect()->route('painel'); // Redireciona para o catálogo (RF02)
        }

        // Se falhar, volta com erro conforme o wireframe
        return back()->withErrors(['erro' => 'Usuário ou senha inválidos.']);
    }

    // Realiza o Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}