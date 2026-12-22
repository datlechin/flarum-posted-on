<?php

/*
 * This file is part of datlechin/flarum-posted-on.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\PostedOn\Tests\unit;

use Datlechin\PostedOn\Platform;
use Datlechin\PostedOn\PlatformResolver;
use Laminas\Diactoros\ServerRequest;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ResolvesThePlatformTest extends TestCase
{
    private const CHROME_WINDOWS = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36';
    private const CHROME_MAC = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36';

    #[Test]
    public function a_request_without_a_user_agent_has_no_platform(): void
    {
        $this->assertNull((new PlatformResolver())->resolve(new ServerRequest()));
    }

    #[Test]
    public function a_bot_has_no_platform(): void
    {
        $this->assertNull($this->resolve('Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'));
    }

    #[Test]
    public function an_unknown_user_agent_has_no_platform(): void
    {
        $this->assertNull($this->resolve('foo'));
    }

    #[Test]
    public function the_platform_version_hint_tells_windows_11_from_windows_10(): void
    {
        $this->assertSame('Windows 11', $this->resolve(self::CHROME_WINDOWS, ['Sec-CH-UA-Platform' => '"Windows"', 'Sec-CH-UA-Platform-Version' => '"15.0.0"'])?->osLabel());
        $this->assertSame('Windows 10', $this->resolve(self::CHROME_WINDOWS, ['Sec-CH-UA-Platform' => '"Windows"', 'Sec-CH-UA-Platform-Version' => '"10.0.0"'])?->osLabel());
    }

    #[Test]
    public function windows_has_no_version_without_the_hint(): void
    {
        $platform = $this->resolve('Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:120.0) Gecko/20100101 Firefox/120.0');

        $this->assertSame('Windows', $platform?->osLabel());
        $this->assertSame('Firefox', $platform->clientName);
    }

    #[Test]
    public function macos_has_no_version_without_the_hint(): void
    {
        $platform = $this->resolve('Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.2 Safari/605.1.15');

        $this->assertSame('macOS', $platform?->osLabel());
        $this->assertSame('Mac', $platform->osFamily);
    }

    #[Test]
    public function macos_keeps_the_version_from_the_hint(): void
    {
        $platform = $this->resolve(self::CHROME_MAC, ['Sec-CH-UA-Platform' => '"macOS"', 'Sec-CH-UA-Platform-Version' => '"14.2.0"']);

        $this->assertSame('macOS', $platform?->osName);
        $this->assertNotNull($platform->osVersion);
    }

    #[Test]
    public function an_iphone_has_its_version_and_device(): void
    {
        $platform = $this->resolve('Mozilla/5.0 (iPhone; CPU iPhone OS 17_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1');

        $this->assertEquals(new Platform(
            osName: 'iOS',
            osVersion: '17.2',
            osFamily: 'iOS',
            clientName: 'Mobile Safari',
            clientVersion: '17.0',
            deviceType: 'smartphone',
            deviceBrand: 'Apple',
            deviceModel: 'iPhone',
        ), $platform);
    }

    #[Test]
    public function android_keeps_the_version_from_the_user_agent(): void
    {
        $platform = $this->resolve('Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Mobile Safari/537.36');

        $this->assertSame('Android 14', $platform?->osLabel());
        $this->assertSame('Pixel 8', $platform->deviceModel);
    }

    #[Test]
    public function the_stored_metadata_has_the_os_client_and_device(): void
    {
        $platform = $this->resolve(self::CHROME_WINDOWS, ['Sec-CH-UA-Platform' => '"Windows"', 'Sec-CH-UA-Platform-Version' => '"15.0.0"']);

        $this->assertSame([
            'os' => ['name' => 'Windows', 'version' => '11', 'family' => 'Windows'],
            'client' => ['name' => 'Chrome', 'version' => '121.0'],
            'device' => ['type' => 'desktop', 'brand' => null, 'model' => null],
        ], $platform?->toArray());
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function resolve(string $userAgent, array $headers = []): ?Platform
    {
        $request = (new ServerRequest())->withHeader('User-Agent', $userAgent);

        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        return (new PlatformResolver())->resolve($request);
    }
}
