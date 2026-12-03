<?php

namespace Jakyeru\Larascord\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Jakyeru\Larascord\Support\GuildAccess;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Allows users who have at least one of the given roles in a guild.
 *
 *   discord.role:123,111,222   role 111 or 222 in guild 123
 *   discord.role               the "guild_roles" config option
 */
class EnsureDiscordRole extends ChecksDiscordAccess
{
    public function __construct(protected GuildAccess $access) {}

    public function handle(Request $request, Closure $next, string ...$arguments): Response
    {
        $required = $arguments === []
            ? config('larascord.guild_roles', [])
            : [array_shift($arguments) => $arguments];

        $account = $this->account($request);

        foreach ($required as $guildId => $roles) {
            try {
                $memberRoles = $this->access->roleIds($account, (string) $guildId);
            } catch (Throwable $e) {
                report($e);

                $this->deny('authorization_failed_roles', $e);
            }

            if ($memberRoles === null) {
                $this->deny('not_member_guild_only');
            }

            if (!array_intersect(array_map('strval', $roles), $memberRoles)) {
                $this->deny('missing_role');
            }
        }

        return $next($request);
    }
}
