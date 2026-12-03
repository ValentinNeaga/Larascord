<?php

namespace Jakyeru\Larascord\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Jakyeru\Larascord\Support\GuildAccess;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Allows users who are members of at least one of the given guilds.
 *
 *   discord.guild:123,456   member of 123 or 456
 *   discord.guild           the "guilds" and "guilds_strict" config options
 */
class EnsureDiscordGuild extends ChecksDiscordAccess
{
    public function __construct(protected GuildAccess $access) {}

    public function handle(Request $request, Closure $next, string ...$guilds): Response
    {
        $strict = false;

        if ($guilds === []) {
            $guilds = config('larascord.guilds', []);
            $strict = (bool) config('larascord.guilds_strict', false);
        }

        $guilds = array_unique(array_map('strval', $guilds));
        $account = $this->account($request);

        if ($guilds === []) {
            return $next($request);
        }

        try {
            $member = array_intersect($guilds, $this->access->guildIds($account));
        } catch (Throwable $e) {
            report($e);

            $this->deny('authorization_failed_guilds', $e);
        }

        $allowed = $strict ? count($member) === count($guilds) : $member !== [];

        if (!$allowed) {
            $this->deny('not_member_guild_only');
        }

        return $next($request);
    }
}
