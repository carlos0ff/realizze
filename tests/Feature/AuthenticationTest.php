<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\PasswordCode;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Notification::fake();
    }

    public function test_registration_login_and_logout(): void
    {
        $credentials = ['email' => 'Exemplo@example.com', 'password' => 'uma-senha-longa'];
        $this->get('/auth/cadastrar')->assertOk();
        $this->post('/auth/cadastrar', $credentials + [
            'name' => 'Exemplo', 'password_confirmation' => $credentials['password'],
        ])->assertRedirect('/auth/entrar');
        $this->assertGuest();
        $user = User::where('email', 'exemplo@example.com')->firstOrFail();
        $this->assertTrue(Hash::check($credentials['password'], $user->password));
        $this->post('/auth/entrar', ['password' => 'errada'] + $credentials)->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/auth/entrar', $credentials + ['remember' => true])->assertRedirect('/app');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        $this->get('/auth/entrar')->assertRedirect('/app');
        $this->get('/app')->assertOk();
        $this->post('/auth/sair')->assertRedirect('/auth/entrar');
        $this->assertGuest();
    }

    public function test_recovery_requires_a_valid_single_use_code(): void
    {
        $user = User::factory()->create();
        $email = ['email' => $user->email];
        $this->get('/auth/recuperar')->assertOk();
        $this->post('/auth/recuperar/confirmar', $email)->assertRedirect('/auth/recuperar/confirmar');
        $this->get('/auth/recuperar/confirmar')->assertOk();
        $this->post('/auth/recuperar', $email)->assertRedirect('/auth/recuperar/verificar');
        $this->get('/auth/recuperar/verificar')->assertOk();
        $code = Notification::sent($user, PasswordCode::class)->first()->code;
        $this->assertDatabaseMissing('password_reset_codes', ['code_hash' => $code]);
        $password = ['password' => 'senha-nova', 'password_confirmation' => 'senha-nova'];
        $this->post('/auth/recuperar/resetar', $password)->assertRedirect('/auth/recuperar');
        $this->post('/auth/recuperar/verificar', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->post('/auth/recuperar/verificar', compact('code'))->assertSessionHas('recovery.token');
        $this->get('/auth/recuperar/'.session('recovery.id'))->assertOk();
        $this->assertDatabaseMissing('password_reset_codes', ['user_id' => $user->id]);
        $this->post('/auth/recuperar/resetar', $password)->assertRedirect('/auth/entrar');
        $this->assertTrue(Hash::check('senha-nova', $user->fresh()->password));
        $this->assertNotNull($user->fresh()->password_changed_at);
        $this->assertGuest();
        $this->post('/auth/recuperar/verificar', compact('code'))->assertRedirect('/auth/recuperar');
    }

    public function test_expired_code_is_rejected(): void
    {
        $user = User::factory()->create();
        $this->post('/auth/recuperar', ['email' => $user->email]);
        $code = Notification::sent($user, PasswordCode::class)->first()->code;
        $this->travel(11)->minutes();
        $this->post('/auth/recuperar/verificar', compact('code'))->assertSessionHasErrors('code')
            ->assertSessionMissing('recovery.token');
    }

    public function test_code_is_blocked_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();
        $this->post('/auth/recuperar', ['email' => $user->email]);
        $code = Notification::sent($user, PasswordCode::class)->first()->code;
        for ($i = 0; $i < 5; $i++) {
            $this->post('/auth/recuperar/verificar', ['code' => '000000'])->assertSessionHasErrors('code');
        }
        $this->post('/auth/recuperar/verificar', compact('code'))->assertSessionHasErrors('code')
            ->assertSessionMissing('recovery.token');
    }

    public function test_unknown_email_receives_same_redirect_without_sending_mail(): void
    {
        $this->post('/auth/recuperar', ['email' => 'ausente@example.org'])->assertRedirect('/auth/recuperar/verificar');
        Notification::assertNothingSent();
    }
}
