# Posted On

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-posted-on.svg)](https://packagist.org/packages/datlechin/flarum-posted-on) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-posted-on.svg)](https://packagist.org/packages/datlechin/flarum-posted-on) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Shows the operating system, browser and device a post was made from.

![A post showing Windows 11, with a tooltip for the browser and device](screenshots/post.png)

## Features

- Shows the operating system next to each post, with its icon. The tooltip adds the browser and device.
- Recorded when the post is created. Editing a post does not change it.
- Tells Windows 11 from Windows 10, and shows the real macOS version, in browsers that send [User-Agent Client Hints](https://developer.mozilla.org/en-US/docs/Web/HTTP/Client_hints#user_agent_client_hints) (Chrome, Edge, Opera). Other browsers show "Windows" or "macOS" without a version.
- Nothing is recorded for bots.
- Users can hide it on all their posts in their privacy settings.

## Installation

Requires Flarum 2.0 and PHP 8.2 or later.

```sh
composer require datlechin/flarum-posted-on:"*"
```

## Updating

```sh
composer update datlechin/flarum-posted-on:"*"
php flarum migrate
php flarum cache:clear
```

## Settings

| Setting | Default | Description |
| --- | --- | --- |
| Show next to posts | Operating system | The operating system, or the operating system and browser. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-posted-on)
- [GitHub](https://github.com/datlechin/flarum-posted-on)
- [Discuss](https://discuss.flarum.org/d/30067)
