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
use Flarum\Post\Post;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;

class ChecksAuthorsWithoutAQueryPerPostTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-posted-on');

        $users = [];
        $discussions = [];
        $posts = [];

        foreach (range(2, 11) as $id) {
            $users[] = ['id' => $id, 'username' => "user$id", 'email' => "user$id@machine.local", 'is_email_confirmed' => 1, 'disclose_posted_on' => $id % 2];
            $discussions[] = ['id' => $id, 'title' => "Discussion $id", 'created_at' => Carbon::now(), 'last_posted_at' => Carbon::now(), 'user_id' => $id, 'first_post_id' => $id, 'last_post_id' => $id, 'comment_count' => 1];
            $posts[] = ['id' => $id, 'number' => 1, 'discussion_id' => $id, 'created_at' => Carbon::now(), 'user_id' => $id, 'type' => 'comment', 'content' => '<t><p>Hi</p></t>', 'posted_on' => 'Linux'];
        }

        $this->prepareDatabase([
            User::class => $users,
            Discussion::class => $discussions,
            Post::class => $posts,
        ]);
    }

    #[Test]
    public function a_list_of_discussions_with_their_first_posts(): void
    {
        $response = $this->send($this->request('GET', '/api/discussions')->withQueryParams(['include' => 'firstPost']));

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame(5, $this->countPostedOn($response->getBody()));
    }

    #[Test]
    public function a_list_of_posts(): void
    {
        $response = $this->send($this->request('GET', '/api/posts'));

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame(5, $this->countPostedOn($response->getBody()));
    }

    private function countPostedOn(string $body): int
    {
        return substr_count($body, '"postedOn":"Linux"');
    }
}
