<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Redireciona o usuário para o provedor OAuth.
     */
    public function redirect(string $provider): RedirectResponse
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Recebe o retorno do provedor OAuth.
     */
    public function callback(string $provider): void
    {
        $user = Socialite::driver($provider)->user();

        dd([
            'provider' => $provider,
            'id'       => $user->getId(),
            'name'     => $user->getName(),
            'email'    => $user->getEmail(),
            'avatar'   => $user->getAvatar(),
        ]);
    }
}
