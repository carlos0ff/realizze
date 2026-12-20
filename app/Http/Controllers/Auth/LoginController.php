<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class LoginController extends Controller
{
    /**
     * Exibe a tela de login.
     *
     * @return Response Página Inertia "Auth/entrar".
     */
    public function index()
    {
        return Inertia::render('Auth/entrar');
    }

   /**
     * Autentica o usuário com e-mail e senha.
     * Limita a 5 tentativas por e-mail + IP e regenera a sessão após o login.
     *
     * @param  Request  $request  Dados `email`, `password` e `remember` (opcional).
     * @return RedirectResponse Redireciona para a URL pretendida ou para `app`.
     * @throws ValidationException Se os dados forem inválidos, as credenciais
     *                             incorretas ou o limite de tentativas excedido.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $key = Str::lower($credentials['email'])
            .'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Muitas tentativas. Tente novamente em {$seconds} segundos.",
            ]);
        }

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {

            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'E-mail ou senha incorretos.',
            ]);
        }

        RateLimiter::clear($key);

        $request->session()->regenerate();

        return redirect()->intended(route('app'));
    }

     /**
     * Encerra a sessão do usuário autenticado.
     * Faz o logout, invalida a sessão atual e regenera o token CSRF.
     *
     * @param  Request  $request  Requisição atual.
     * @return RedirectResponse Redireciona para a rota `auth.login`.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}
