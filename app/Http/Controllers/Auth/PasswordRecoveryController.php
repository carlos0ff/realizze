<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\PasswordCode;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Inertia\Inertia;
use Inertia\Response;

class PasswordRecoveryController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Recuperar');
    }

    public function prepare(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);

        $request->session()->put('recovery', ['email' => Str::lower($data['email'])]);

        return to_route('auth.password.confirm');
    }

    public function confirm(Request $request): Response|RedirectResponse
    {
        $email = $request->session()->get('recovery.email');

        return $email ? Inertia::render('Auth/Confirmar', compact('email')) : to_route('auth.password.request');
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);
        $email = Str::lower($data['email']);
        $id = (string) Str::uuid();
        $key = 'recovery:'.$email;

        if (RateLimiter::tooManyAttempts($key, 1)) {
            return back()->withErrors(['email' => 'Aguarde um minuto antes de solicitar outro código.']);
        }

        RateLimiter::hit($key, 60);
        $request->session()->put('recovery', ['email' => $email, 'id' => $id]);
        $user = User::where('email', $email)->first();

        if ($user) {
            $code = (string) random_int(100000, 999999);
            DB::table('password_reset_codes')->upsert([[
                'user_id' => $user->id,
                'challenge_id' => $id,
                'code_hash' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(PasswordCode::MINUTES),
            ]], ['user_id']);
            $user->notify(new PasswordCode($code));
        }

        return to_route('auth.password.challenge');
    }

    public function challenge(Request $request): Response|RedirectResponse
    {
        if (! $request->session()->has('recovery.id')) {
            return to_route('auth.password.request');
        }

        return Inertia::render('Auth/Verificar', ['email' => $request->session()->get('recovery.email')]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'digits:6']]);
        $id = $request->session()->get('recovery.id');
        if (! $id) {
            return to_route('auth.password.request');
        }

        $token = DB::transaction(function () use ($id, $data, $request) {
            $query = DB::table('password_reset_codes')->where('challenge_id', $id);
            $row = $query->lockForUpdate()->first();
            if (! $row || now()->gte($row->expires_at) || $row->attempts >= 5) {
                return null;
            }

            if (! Hash::check((string) $data['code'], $row->code_hash)) {
                $query->increment('attempts');
                return null;
            }

            $query->delete();
            $user = User::whereKey($row->user_id)->where('email', $request->session()->get('recovery.email'))->first();

            return $user ? Password::createToken($user) : null;
        });

        if (! $token) {
            return back()->withErrors(['code' => 'Código inválido ou expirado. Solicite outro código se necessário.']);
        }

        $request->session()->regenerate();
        $request->session()->put('recovery.token', $token);

        return to_route('auth.password.reset', ['code' => $id]);
    }

    public function edit(Request $request, string $code): Response|RedirectResponse
    {
        if ($request->session()->get('recovery.id') !== $code || ! $request->session()->has('recovery.token')) {
            return to_route('auth.password.request');
        }

        return Inertia::render('Auth/Redefinir');
    }

    public function update(Request $request): RedirectResponse
    {
        $recovery = $request->session()->get('recovery');
        if (empty($recovery['token'])) {
            return to_route('auth.password.request');
        }

        $data = $request->validate(['password' => ['required', 'string', 'confirmed', PasswordRule::min(8)]]);
        $result = Password::reset([
            'email' => $recovery['email'],
            'token' => $recovery['token'],
            'password' => $data['password'],
        ], function (User $user, string $password) {
            $user->forceFill(['password' => $password, 'password_changed_at' => now()])
                ->setRememberToken(Str::random(60));
            $user->save();
            DB::table('password_reset_codes')->where('user_id', $user->id)->delete();
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            }
            event(new PasswordReset($user));
        });

        $request->session()->forget('recovery');
        if ($result !== Password::PASSWORD_RESET) {
            return to_route('auth.password.request')->withErrors(['email' => 'O prazo expirou. Solicite outro código.']);
        }

        return to_route('auth.login')->with('status', 'Senha alterada. Entre com a nova senha.');
    }
}
