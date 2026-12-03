<p align="center">
    <a href="https://github.com/JakyeRU/Larascord" target="_blank">
        <img src="https://raw.githubusercontent.com/JakyeRU/Larascord/main/Larascord-transparent.png" height=200>
    </a>
</p>

<p align="center">
    <img src="https://img.shields.io/github/actions/workflow/status/JakyeRU/Larascord/run-tests.yml?logo=github&branch=main&style=for-the-badge" alt="build">
    <img src="https://img.shields.io/packagist/dt/jakyeru/larascord?logo=packagist&style=for-the-badge" alt="downloads">
    <img src="https://img.shields.io/github/v/release/jakyeru/larascord?logo=github&color=blue&style=for-the-badge" alt="release">
</p>

# About Larascord
Larascord is a package that allows users to log in to your Laravel application using their Discord account (through the OAuth2 protocol) without the need to handle or store any of the user's sensitive credentials.

It can be installed in a new application or in an existing one. The Discord profile is stored in the `larascord_accounts` table and linked to your user model through a `user_id` foreign key. No views, assets or starter kits are published, and all routes are registered under the configured prefix.

# Demo
You can see a demo of Larascord in action on [demo.jakye.me/larascord](https://demo.jakye.me/larascord).

# Installation
Please read the [Documentation](https://larascord.jakye.me/getting_started) for installation instructions.

# Contributing
Thank you for considering contributing to Larascord! You can read the contribution guide [here](https://github.com/JakyeRU/Larascord/blob/main/.github/CONTRIBUTING.md).

# Code of Conduct
In order to ensure that the community is welcoming to everyone, please review and abide by the [Code of Conduct](https://github.com/JakyeRU/Larascord/blob/main/.github/CODE_OF_CONDUCT.md).

# Security Vulnerabilities
If you need to report a security vulnerability please read our [Security Policy](https://github.com/JakyeRU/Larascord/blob/main/.github/SECURITY.md).

# License
Larascord is open-sourced software licensed under the [Mozilla Public License 2.0](https://github.com/JakyeRU/Larascord/blob/main/LICENSE) (MPL-2.0).

You can use Larascord in any project, open source or proprietary, without releasing your own code. If you modify Larascord's own files and distribute them, you must make those modified files available under the MPL-2.0.

Versions up to and including v8.0.0 were released under the MIT license and remain available under those terms.

If you encounter any other error(s), please open an issue on [GitHub](https://github.com/JakyeRU/Larascord/issues/new/choose).
