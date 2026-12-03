<?php

namespace Jakyeru\Larascord\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Jakyeru\Larascord\Facades\Larascord;
use Jakyeru\Larascord\Models\DiscordAccount;
use Jakyeru\Larascord\Tests\Fixtures\User;
use Jakyeru\Larascord\Tests\TestCase;
use Jakyeru\Larascord\Types\AccessToken;

class AccessMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected const GUILD = '111111111111111111';

    protected const ROLE = '222222222222222222';

    protected function getEnvironmentSetUp($app): void
    {
        parent::getEnvironmentSetUp($app);

        $app['config']->set('larascord.access_cache.store', 'array');
    }

    protected function defineRoutes($router): void
    {
        Route::middleware(['web', 'discord.guild:' . self::GUILD])->get('/members', fn () => 'members');
        Route::middleware(['web', 'discord.guild:' . self::GUILD . ',333'])->get('/either', fn () => 'either');
        Route::middleware(['web', 'discord.guild'])->get('/configured-guilds', fn () => 'configured');
        Route::middleware(['web', 'discord.role:' . self::GUILD . ',' . self::ROLE . ',444'])->get('/staff', fn () => 'staff');
        Route::middleware(['web', 'discord.role'])->get('/configured-roles', fn () => 'configured');
    }

    protected function user(string $scope = 'identify email guilds guilds.members.read'): User
    {
        $user = User::create(['name' => 'Jakye', 'email' => 'jakye@example.com', 'password' => 'secret']);

        $account = DiscordAccount::create([
            'user_id' => $user->getKey(),
            'discord_id' => '81384788765712384',
            'username' => 'jakye',
            'discriminator' => '0',
        ]);

        Larascord::storeAccessToken($account, $this->token($scope));

        return $user;
    }

    protected function token(string $scope): AccessToken
    {
        return new AccessToken((object) [
            'access_token' => 'at', 'token_type' => 'Bearer', 'expires_in' => 604800,
            'refresh_token' => 'rt', 'scope' => $scope,
        ]);
    }

    protected function fakeGuilds(array $ids, int $status = 200): void
    {
        Http::fake([
            'discord.com/api/users/@me/guilds' => Http::response(
                $status === 200 ? array_map(fn ($id) => $this->guild($id), $ids) : [],
                $status,
            ),
        ]);
    }

    protected function guild(string $id): array
    {
        return ['id' => $id, 'name' => 'Guild', 'icon' => null, 'owner' => false, 'permissions' => '0', 'permissions_new' => '0', 'features' => []];
    }

    protected function fakeMember(array $roles, int $status = 200): void
    {
        Http::fake([
            'discord.com/api/users/@me/guilds/*/member' => Http::response(
                $status === 200 ? ['avatar' => null, 'joined_at' => '2024-01-01T00:00:00+00:00', 'nick' => null, 'roles' => $roles, 'deaf' => false, 'mute' => false] : ['message' => 'Unknown Guild', 'code' => 10004],
                $status,
            ),
        ]);
    }

    public function test_guests_are_not_authenticated()
    {
        $this->getJson('/members')->assertUnauthorized();
    }

    public function test_users_without_a_discord_account_are_denied()
    {
        $user = User::create(['name' => 'Jakye', 'email' => 'jakye@example.com', 'password' => 'secret']);

        $this->actingAs($user)->get('/members')->assertForbidden();
    }

    public function test_guild_members_are_allowed()
    {
        $this->fakeGuilds([self::GUILD]);

        $this->actingAs($this->user())->get('/members')->assertOk()->assertSee('members');
    }

    public function test_users_outside_the_guild_are_denied()
    {
        $this->fakeGuilds(['999']);

        $this->actingAs($this->user())->get('/members')->assertForbidden();
    }

    public function test_one_of_several_guilds_is_enough()
    {
        $this->fakeGuilds(['333']);

        $this->actingAs($this->user())->get('/either')->assertOk();
    }

    public function test_guilds_are_cached()
    {
        $this->fakeGuilds([self::GUILD]);
        $user = $this->user();

        $this->actingAs($user)->get('/members')->assertOk();
        $this->actingAs($user)->get('/members')->assertOk();

        Http::assertSentCount(1);
    }

    public function test_leaving_the_guild_ends_access_once_the_cache_expires()
    {
        Http::fake([
            'discord.com/api/users/@me/guilds' => Http::sequence()
                ->push([$this->guild(self::GUILD)])
                ->push([]),
        ]);
        $user = $this->user();

        $this->actingAs($user)->get('/members')->assertOk();

        $this->travel(301)->seconds();

        $this->actingAs($user)->get('/members')->assertForbidden();
    }

    public function test_logging_in_again_clears_the_cache()
    {
        Http::fake([
            'discord.com/api/users/@me/guilds' => Http::sequence()
                ->push([])
                ->push([$this->guild(self::GUILD)]),
        ]);
        $user = $this->user();

        $this->actingAs($user)->get('/members')->assertForbidden();

        Larascord::storeAccessToken($user->discordAccount, $this->token('identify email guilds'));

        $this->actingAs($user)->get('/members')->assertOk();
    }

    public function test_discord_errors_deny_access_and_are_not_cached()
    {
        Http::fake([
            'discord.com/api/users/@me/guilds' => Http::sequence()
                ->push([], 500)
                ->push([$this->guild(self::GUILD)]),
        ]);
        $user = $this->user();

        $this->actingAs($user)->get('/members')->assertForbidden();
        $this->actingAs($user)->get('/members')->assertOk();
    }

    public function test_a_missing_scope_denies_access()
    {
        $this->fakeGuilds([self::GUILD]);

        $this->actingAs($this->user('identify email'))->get('/members')->assertForbidden();

        Http::assertNothingSent();
    }

    public function test_without_arguments_the_configured_guilds_are_used()
    {
        config(['larascord.guilds' => [self::GUILD, '333'], 'larascord.guilds_strict' => true]);
        $this->fakeGuilds([self::GUILD]);

        $this->actingAs($this->user())->get('/configured-guilds')->assertForbidden();

        config(['larascord.guilds_strict' => false]);

        $this->actingAs(User::first())->get('/configured-guilds')->assertOk();
    }

    public function test_without_arguments_or_configured_guilds_everyone_with_an_account_is_allowed()
    {
        $this->actingAs($this->user())->get('/configured-guilds')->assertOk();

        Http::assertNothingSent();
    }

    public function test_users_with_one_of_the_roles_are_allowed()
    {
        $this->fakeMember(['444']);

        $this->actingAs($this->user())->get('/staff')->assertOk()->assertSee('staff');
    }

    public function test_users_without_the_roles_are_denied()
    {
        $this->fakeMember(['555']);

        $this->actingAs($this->user())->get('/staff')->assertForbidden();
    }

    public function test_users_outside_the_guild_are_denied_by_the_role_check()
    {
        $this->fakeMember([], 404);
        $user = $this->user();

        $this->actingAs($user)->get('/staff')->assertForbidden();
        $this->actingAs($user)->get('/staff')->assertForbidden();

        Http::assertSentCount(1);
    }

    public function test_without_arguments_the_configured_roles_are_used()
    {
        config(['larascord.guild_roles' => [self::GUILD => [self::ROLE]]]);
        $this->fakeMember([self::ROLE]);

        $this->actingAs($this->user())->get('/configured-roles')->assertOk();
    }

    public function test_the_user_helpers_use_the_same_checks()
    {
        Http::fake([
            'discord.com/api/users/@me/guilds/*/member' => Http::response(['avatar' => null, 'joined_at' => '2024-01-01T00:00:00+00:00', 'nick' => null, 'roles' => [self::ROLE], 'deaf' => false, 'mute' => false]),
            'discord.com/api/users/@me/guilds' => Http::response([$this->guild(self::GUILD)]),
        ]);
        $user = $this->user();

        $this->assertTrue($user->inDiscordGuild(self::GUILD));
        $this->assertFalse($user->inDiscordGuild('999'));
        $this->assertTrue($user->hasDiscordRole(self::GUILD, self::ROLE));
        $this->assertFalse($user->hasDiscordRole(self::GUILD, '999'));

        Http::assertSentCount(2);
    }
}
