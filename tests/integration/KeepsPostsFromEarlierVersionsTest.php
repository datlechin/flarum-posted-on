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
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;

class KeepsPostsFromEarlierVersionsTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-posted-on');

        $this->prepareDatabase([
            User::class => [
                $this->normalUser(),
                ['id' => 3, 'username' => 'private', 'email' => 'private@machine.local', 'is_email_confirmed' => 1, 'disclose_posted_on' => 0],
            ],
            Discussion::class => [
                ['id' => 1, 'title' => 'Hello', 'created_at' => Carbon::now(), 'last_posted_at' => Carbon::now(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 3],
            ],
            Post::class => [
                ['id' => 1, 'number' => 1, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Hello</p></t>', 'posted_on' => 'Windows 10'],
                ['id' => 2, 'number' => 2, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 3, 'type' => 'comment', 'content' => '<t><p>Hi</p></t>', 'posted_on' => 'iPhone'],
                ['id' => 3, 'number' => 3, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => null, 'type' => 'comment', 'content' => '<t><p>Bye</p></t>', 'posted_on' => 'Android'],
                ['id' => 4, 'number' => 4, 'discussion_id' => 1, 'created_at' => Carbon::now(), 'user_id' => 2, 'type' => 'discussionRenamed', 'content' => '["Hi","Hello"]'],
            ],
        ]);
    }

    #[Test]
    public function a_post_with_only_the_old_text_still_shows_it(): void
    {
        $attributes = $this->postAttributes(1);

        $this->assertSame('Windows 10', $attributes['postedOn']);
        $this->assertNull($attributes['postedOnMeta']);
    }

    #[Test]
    public function an_old_choice_to_hide_it_is_kept(): void
    {
        $this->assertNull($this->postAttributes(2)['postedOn']);
    }

    #[Test]
    public function a_post_by_a_deleted_user_still_shows_it(): void
    {
        $this->assertSame('Android', $this->postAttributes(3)['postedOn']);
    }

    #[Test]
    public function event_posts_have_no_platform(): void
    {
        $this->assertArrayNotHasKey('postedOn', $this->postAttributes(4));
    }

    /**
     * @return array<string, mixed>
     */
    private function postAttributes(int $id): array
    {
        $response = $this->send($this->request('GET', "/api/posts/$id"));

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());

        return json_decode((string) $response->getBody(), true)['data']['attributes'];
    }
}
