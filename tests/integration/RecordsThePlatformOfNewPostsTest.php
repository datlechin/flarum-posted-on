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

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Post\CommentPost;
use Flarum\Post\Post;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class RecordsThePlatformOfNewPostsTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    private const CHROME_WINDOWS = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36';
    private const SAFARI_IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1';

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-posted-on');

        $this->prepareDatabase([
            User::class => [$this->normalUser()],
            Discussion::class => [
                ['id' => 1, 'title' => 'Hello', 'created_at' => Carbon::now(), 'last_posted_at' => Carbon::now(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 1],
            ],
            Post::class => [
                ['id' => 1, 'number' => 1, 'discussion_id' => 1, 'created_at' => Carbon::now()->subHour(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Hello</p></t>'],
            ],
        ]);
    }

    #[Test]
    public function a_reply_records_the_platform_it_was_made_from(): void
    {
        $response = $this->reply(self::CHROME_WINDOWS, ['Sec-CH-UA-Platform' => '"Windows"', 'Sec-CH-UA-Platform-Version' => '"15.0.0"']);

        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());

        $attributes = $this->attributes($response);

        $this->assertSame('Windows 11', $attributes['postedOn']);
        $this->assertSame([
            'os' => ['name' => 'Windows', 'version' => '11', 'family' => 'Windows'],
            'client' => ['name' => 'Chrome', 'version' => '121.0'],
            'device' => ['type' => 'desktop', 'brand' => null, 'model' => null],
        ], $attributes['postedOnMeta']);

        $post = CommentPost::query()->findOrFail($this->id($response));

        $this->assertSame('Windows 11', $post->posted_on);
        $this->assertSame('Chrome', $post->posted_on_meta['client']['name']);
    }

    #[Test]
    public function the_first_post_of_a_new_discussion_records_it(): void
    {
        $response = $this->send(
            $this->request('POST', '/api/discussions', [
                'authenticatedAs' => 2,
                'json' => ['data' => ['type' => 'discussions', 'attributes' => ['title' => 'From my phone', 'content' => 'Hi']]],
            ])->withHeader('User-Agent', self::SAFARI_IPHONE)
        );

        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());

        $discussion = Discussion::query()->findOrFail($this->id($response));

        $this->assertSame('iOS 17.2', $discussion->firstPost?->posted_on);
    }

    #[Test]
    public function editing_a_post_keeps_the_platform_it_was_made_from(): void
    {
        $id = $this->id($this->reply(self::SAFARI_IPHONE));

        $response = $this->send(
            $this->request('PATCH', "/api/posts/$id", [
                'authenticatedAs' => 1,
                'json' => ['data' => ['type' => 'posts', 'attributes' => ['content' => 'Edited by an admin']]],
            ])->withHeader('User-Agent', self::CHROME_WINDOWS)
        );

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame('iOS 17.2', $this->attributes($response)['postedOn']);
        $this->assertSame('iOS 17.2', CommentPost::query()->findOrFail($id)->posted_on);
    }

    #[Test]
    public function a_bot_records_nothing(): void
    {
        $response = $this->reply('Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)');

        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());
        $this->assertNull($this->attributes($response)['postedOn']);
        $this->assertNull($this->attributes($response)['postedOnMeta']);
    }

    #[Test]
    public function a_request_without_a_user_agent_records_nothing(): void
    {
        $response = $this->send($this->replyRequest());

        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());
        $this->assertNull(CommentPost::query()->findOrFail($this->id($response))->posted_on_meta);
    }

    /**
     * @param  array<string, string>  $headers
     */
    private function reply(string $userAgent, array $headers = []): ResponseInterface
    {
        $request = $this->replyRequest()->withHeader('User-Agent', $userAgent);

        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        return $this->send($request);
    }

    private function replyRequest(): ServerRequestInterface
    {
        return $this->request('POST', '/api/posts', [
            'authenticatedAs' => 2,
            'json' => ['data' => ['type' => 'posts', 'attributes' => ['content' => 'A reply'], 'relationships' => ['discussion' => ['data' => ['type' => 'discussions', 'id' => '1']]]]],
        ]);
    }

    private function id(ResponseInterface $response): int
    {
        return (int) json_decode((string) $response->getBody(), true)['data']['id'];
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(ResponseInterface $response): array
    {
        return json_decode((string) $response->getBody(), true)['data']['attributes'];
    }
}
