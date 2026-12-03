<p align="center">
    <a href="https://github.com/ValentinNeaga/Larascord">
        <picture>
            <source media="(prefers-color-scheme: dark)" srcset=".github/logo-dark.png">
            <img src=".github/logo-light.png" alt="Larascord" height="110">
        </picture>
    </a>
</p>

<p align="center">
    Larascord lets users log in to your Laravel application with their Discord account, and lets you limit access to members of your Discord servers and roles.
</p>

<p align="center">
    <a href="https://github.com/ValentinNeaga/Larascord/releases"><img src="https://img.shields.io/github/v/release/ValentinNeaga/Larascord?style=flat-square&color=6aaef0&label=release" alt="release"></a>
    <a href="https://packagist.org/packages/jakyeru/larascord"><img src="https://img.shields.io/packagist/dt/jakyeru/larascord?style=flat-square&color=a3d67b" alt="downloads"></a>
    <img src="https://img.shields.io/badge/laravel-13-ef6f6c?style=flat-square" alt="Laravel 13">
    <img src="https://img.shields.io/packagist/php-v/jakyeru/larascord?style=flat-square&color=c98ff2" alt="PHP">
    <img src="https://img.shields.io/badge/license-MPL--2.0-e8c77d?style=flat-square" alt="MPL-2.0">
</p>

<p align="center">
    <a href="#installation">Installation</a> ·
    <a href="#features">Features</a> ·
    <a href="#limiting-access">Limiting Access</a> ·
    <a href="https://larascord.valentinneaga.ro">Documentation</a> ·
    <a href="#version-compatibility">Version Compatibility</a>
</p>

<p align="center">
    <img src=".github/screenshot-routes.png" alt="Routes limited to Discord server members and roles with Larascord's middleware" width="100%">
</p>

## Installation
You can install the package via composer:

```bash
composer require jakyeru/larascord
```

Then run the installation command. It asks for your Discord application's client ID and secret, writes them to your `.env` file, publishes the configuration and migrations, and runs them:

```bash
php artisan larascord:install
```

Add a login link anywhere in your views:

```blade
<a href="{{ route('larascord.redirect') }}">Log in with Discord</a>
```

You can find the client ID and secret in the OAuth2 tab of your application in the [Discord Developer Portal](https://discord.com/developers/applications). Add `https://your-app.test/larascord/callback` as a redirect URL there.

> [!NOTE]
> Larascord works in new and existing applications. It keeps the Discord profile in its own `larascord_accounts` table, linked to your users through a `user_id` column, and publishes no views, assets or starter kits.

## Features
- **Log in with Discord.** Users are matched to an existing account by e-mail, or a new one is created. Both can be turned off, or you can resolve users yourself.
- **Link and unlink.** Logged-in users can connect a Discord account to their existing account, and disconnect it again.
- **Server and role checks.** Allow only members of certain servers, or members with certain roles, at login and on every request.
- **Discord data on your users.** Read a user's servers, roles, connections and avatar, or add them to a server, through the `InteractsWithDiscord` trait.
- **Tokens handled for you.** Access tokens are stored and refreshed automatically when they expire.
- **Events** when an account is created, linked, updated or unlinked, and when a user logs in.
- **Safe by default.** The login flow is protected against cross-site request forgery, and the user's Discord password never reaches your application.

## Limiting Access
Use the `discord.guild` and `discord.role` middleware to limit routes to members of your Discord servers. They check on every request, so access ends when someone leaves the server or loses the role.

```php
// Members of the server
Route::middleware(['auth', 'discord.guild:81384788765712384'])->group(function () {
    // ...
});

// Members with role 1027372845372432384 in that server
Route::middleware(['auth', 'discord.role:81384788765712384,1027372845372432384'])->get('/moderation', ...);
```

The same checks are available in gates and policies:

```php
Gate::define('moderate', fn (User $user) => $user->hasDiscordRole('81384788765712384', '1027372845372432384'));
```

Results are cached for 5 minutes, so Discord is not called on every request. Server checks need the `guilds` scope, and role checks need `guilds` and `guilds.members.read`. See [Guild and Role Middleware](https://larascord.valentinneaga.ro/guild_middleware) for the details.

## Documentation
Configuration, events, the user resolver and everything else are covered in the [documentation](https://larascord.valentinneaga.ro).

You can also see Larascord in action on [demo.jakye.me/larascord](https://demo.jakye.me/larascord).

## Version Compatibility
> [!NOTE]
> Larascord follows [Laravel's Support Policy](https://laravel.com/docs/master/releases).

| Laravel Version |  Larascord Version  | PHP Version | Active Support | Security Fixes |
|:---------------:|:-------------------:|:-----------:|:--------------:|:--------------:|
|       13        |        ^8.0         |  8.3 - 8.5  |       ✅        |       ✅        |
|       12        |        ^7.0         |  8.2 - 8.4  |       ❌        |       ❌        |
|       11        |        ^6.0         |  8.2 - 8.3  |       ❌        |       ❌        |
|       10        |     ^4.1, ^5.0      |  8.1 - 8.2  |       ❌        |       ❌        |
|        9        |    4.0.0 - 4.0.3    |  8.0 - 8.1  |       ❌        |       ❌        |
|        8        |    1.x, 2.x, 3.x    |     8.0     |       ❌        |       ❌        |

## Contributing
Thank you for considering contributing to Larascord! You can read the contribution guide [here](https://github.com/ValentinNeaga/Larascord/blob/main/.github/CONTRIBUTING.md).

## Code of Conduct
In order to ensure that the community is welcoming to everyone, please review and abide by the [Code of Conduct](https://github.com/ValentinNeaga/Larascord/blob/main/.github/CODE_OF_CONDUCT.md).

## Security Vulnerabilities
If you need to report a security vulnerability please read our [Security Policy](https://github.com/ValentinNeaga/Larascord/blob/main/.github/SECURITY.md).

## License
Larascord is open-sourced software licensed under the [Mozilla Public License 2.0](https://github.com/ValentinNeaga/Larascord/blob/main/LICENSE) (MPL-2.0).

You can use Larascord in any project, open source or proprietary, without releasing your own code. If you modify Larascord's own files and distribute them, you must make those modified files available under the MPL-2.0.

Versions up to and including v8.0.0 were released under the MIT license and remain available under those terms.

If you encounter any other error(s), please open an issue on [GitHub](https://github.com/ValentinNeaga/Larascord/issues/new/choose).
