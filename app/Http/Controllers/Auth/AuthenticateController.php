<?php

namespace App\Http\Controllers\Auth;

use  App\Http\Requests\Auth\AuthenticateRequest;

use Illuminate\Http\RedirectResponse;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class AuthenticateController
{
    /**
     * Handle the incoming request.
     * @return RedirectResponse
     */
    public function __invoke(AuthenticateRequest $request): RedirectResponse
    {

        $validated = $request->validated();

        $credentials = [
            "email" => $validated['email'],
            "password" => $validated['password'],
            // "remember" => $validated['remember'] ?? false,
        ];

        if (Auth::attempt($credentials, $validated['remember'])) {
           Session::regenerate();

        //    Inertia::flash();

           return  Redirect::route('app.app');
        }

        dump($request);
        die;

        return Redirect::back()
            ->withErrors('Não foi possível processar sua solicitação. Tente novamente.')
            ->withInput($request->only('email', 'remember'));

    }
}
