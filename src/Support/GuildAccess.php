<?php

namespace Jakyeru\Larascord\Support;

use Exception;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Jakyeru\Larascord\Models\DiscordAccount;
use Jakyeru\Larascord\Services\DiscordService;
use Jakyeru\Larascord\Types\AccessToken;

class GuildAccess
{
    /**
     * Get the IDs of the guilds the account is a member of.
     *
     * @throws Exception
     */
    public function guildIds(DiscordAccount $account): array
    {
        return $this->cache()->remember($this->key($account, 'guilds'), $this->ttl(), function () use ($account) {
            $guilds = app(DiscordService::class)->getCurrentUserGuilds($this->accessToken($account));

            return array_values(array_map(fn ($guild) => (string) $guild->id, $guilds));
        });
    }

    /**
     * Get the IDs of the account's roles in a guild, or null when it is not a member.
     *
     * @throws Exception
     */
    public function roleIds(DiscordAccount $account, string $guildId): ?array
    {
        $roles = $this->cache()->remember($this->key($account, 'roles:' . $guildId), $this->ttl(), function () use ($account, $guildId) {
            try {
                $member = app(DiscordService::class)->getGuildMember($this->accessToken($account), $guildId);
            } catch (RequestException $e) {
                if ($e->response->status() === 404) {
                    return false;
                }

                throw $e;
            }

            return array_values(array_map('strval', $member->roles));
        });

        return $roles === false ? null : $roles;
    }

    /**
     * Forget the cached guilds and roles of the account.
     */
    public function forget(DiscordAccount $account): void
    {
        $this->cache()->forever($this->versionKey($account), Str::random(8));
    }

    /**
     * Get a valid access token for the account.
     *
     * @throws Exception
     */
    protected function accessToken(DiscordAccount $account): AccessToken
    {
        $accessToken = $account->getAccessToken();

        if (!$accessToken) {
            throw new Exception('The Discord account has no access token. The user has to log in again.');
        }

        return $accessToken;
    }

    /**
     * Get a cache key. It changes when the account's cache is forgotten.
     */
    protected function key(DiscordAccount $account, string $name): string
    {
        $version = $this->cache()->rememberForever($this->versionKey($account), fn () => Str::random(8));

        return 'larascord:' . $account->discord_id . ':' . $version . ':' . $name;
    }

    protected function versionKey(DiscordAccount $account): string
    {
        return 'larascord:' . $account->discord_id . ':version';
    }

    protected function ttl(): int
    {
        return (int) config('larascord.access_cache.ttl', 300);
    }

    protected function cache(): Repository
    {
        return Cache::store(config('larascord.access_cache.store'));
    }
}
