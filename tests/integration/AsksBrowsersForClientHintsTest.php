<?php

/*
 * This file is part of datlechin/flarum-posted-on.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\PostedOn\Tests\integration;

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class AsksBrowsersForClientHintsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-posted-on');
    }

    #[Test]
    public function forum_pages_ask_for_the_platform_version(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString('Sec-CH-UA-Platform-Version', $response->getHeaderLine('Accept-CH'));
        $this->assertSame('Sec-CH-UA-Platform-Version', $response->getHeaderLine('Critical-CH'));
    }

    #[Test]
    public function the_forum_gets_the_default_display_mode(): void
    {
        $this->assertSame('os_only', $this->forumAttribute('postedOnDisplayMode'));
    }

    #[Test]
    public function the_forum_gets_the_chosen_display_mode(): void
    {
        $this->setting('datlechin-posted-on.display_mode', 'os_browser');

        $this->assertSame('os_browser', $this->forumAttribute('postedOnDisplayMode'));
    }

    private function forumAttribute(string $name): mixed
    {
        $body = json_decode((string) $this->send($this->request('GET', '/api'))->getBody(), true);

        return $body['data']['attributes'][$name] ?? null;
    }
}
