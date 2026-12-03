<?php

namespace Jakyeru\Larascord\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Jakyeru\Larascord\Models\DiscordAccount;
use Jakyeru\Larascord\Tests\Fixtures\User;
use Jakyeru\Larascord\Tests\TestCase;
use Orchestra\Testbench\Attributes\WithConfig;

class VerifiedAccountTest extends TestCase
{
    use RefreshDatabase;

    protected function fakeDiscord(?bool $verified): void
    {
        $profile = [
            'id' => '81384788765712384',
            'username' => 'jakye',
            'global_name' => 'Jakye',
            'discriminator' => '0',
            'avatar' => null,
            'email' => 'jakye@example.com',
            'locale' => 'en-US',
            'mfa_enabled' => true,
        ];

        if ($verified !== null) {
            $profile['verified'] = $verified;
        }

        Http::fake([
            'discord.com/api/oauth2/token' => Http::response([
                'access_token' => 'access-token',
                'token_type' => 'Bearer',
                'expires_in' => 604800,
                'refresh_token' => 'refresh-token',
                'scope' => 'identify email',
            ]),
            'discord.com/api/users/@me' => Http::response($profile),
        ]);
    }

    #[WithConfig('larascord.require_verified', true)]
    public function test_unverified_accounts_are_rejected_before_a_user_is_created()
    {
        $this->fakeDiscord(false);

        $response = $this->get('/larascord/callback?code=valid-code');

        $response->assertRedirect('/');
        $response->assertSessionHas('error', 'Verify the e-mail address of your Discord account, then log in again.');
        $this->assertGuest();
        $this->assertSame(0, User::count());
        $this->assertSame(0, DiscordAccount::count());
    }

    #[WithConfig('larascord.require_verified', true)]
    public function test_accounts_without_a_verified_flag_are_rejected()
    {
        $this->fakeDiscord(null);

        $this->get('/larascord/callback?code=valid-code')
            ->assertSessionHas('error', 'Verify the e-mail address of your Discord account, then log in again.');

        $this->assertSame(0, User::count());
    }

    #[WithConfig('larascord.require_verified', true)]
    public function test_verified_accounts_can_log_in()
    {
        $this->fakeDiscord(true);

        $this->get('/larascord/callback?code=valid-code')->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertSame(1, User::count());
    }

    public function test_unverified_accounts_can_log_in_when_the_option_is_off()
    {
        $this->fakeDiscord(false);

        $this->get('/larascord/callback?code=valid-code')->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertSame(1, User::count());
    }

    #[WithConfig('larascord.require_verified', true)]
    #[WithConfig('larascord.scopes', ['identify'])]
    public function test_the_email_scope_is_required()
    {
        $this->fakeDiscord(true);

        $this->get('/larascord/callback?code=valid-code')
            ->assertSessionHas('error', 'The "email" scope is required to check that the Discord account is verified.');

        $this->assertGuest();
        Http::assertNothingSent();
    }

    #[WithConfig('larascord.require_verified', true)]
    public function test_unverified_accounts_cannot_be_linked()
    {
        $user = User::create(['name' => 'Existing User', 'email' => 'user@example.com', 'password' => 'secret']);

        $this->fakeDiscord(false);

        $this->actingAs($user)->get('/larascord/link');
        $this->actingAs($user)->get('/larascord/callback?code=valid-code')
            ->assertSessionHas('error', 'Verify the e-mail address of your Discord account, then log in again.');

        $this->assertFalse($user->fresh()->hasDiscordAccount());
    }
}
