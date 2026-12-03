<?php

namespace Jakyeru\Larascord\Http\Middleware;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Jakyeru\Larascord\Models\DiscordAccount;
use Throwable;

abstract class ChecksDiscordAccess
{
    /**
     * Get the Discord account of the authenticated user.
     *
     * @throws AuthenticationException
     */
    protected function account(Request $request): DiscordAccount
    {
        $guard = config('larascord.guard', 'web');
        $user = $request->user($guard);

        if (!$user) {
            throw new AuthenticationException('Unauthenticated.', [$guard]);
        }

        $account = DiscordAccount::forUser($user);

        if (!$account) {
            $this->deny('missing_discord_account');
        }

        return $account;
    }

    /**
     * Abort with the configured error message.
     */
    protected function deny(string $key, ?Throwable $exception = null): never
    {
        $message = config('larascord.error_messages.' . $key . '.message', 'You are not allowed to access this page.');

        if ($exception && app()->hasDebugModeEnabled()) {
            $message .= ' ' . $exception->getMessage();
        }

        abort(403, $message);
    }
}
