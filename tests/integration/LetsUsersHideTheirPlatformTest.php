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
use Psr\Http\Message\ResponseInterface;

class LetsUsersHideTheirPlatformTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-posted-on');

        $this->prepareDatabase([
            User::class => [
                $this->normalUser(),
                ['id' => 3, 'username' => 'other', 'email' => 'other@machine.local', 'is_email_confirmed' => 1],
            ],
            Discussion::class => [
                ['id' => 1, 'title' => 'Hello', 'created_at' => Carbon::now(), 'last_posted_at' => Carbon::now(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 1],
            ],
            Post::class => [
                ['id' => 1, 'number' => 1, 'discussion_id' => 1, 'created_at' => Carbon::now()->subHour(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Hello</p></t>'],
            ],
        ]);
    }

    #[Test]
    public function others_see_the_platform_by_default(): void
    {
        $id = $this->replyFromAnIphone();

        $this->assertSame('iOS 17.2', $this->postAttributes($id, null)['postedOn'] ?? null);
        $this->assertSame('iOS 17.2', $this->postAttributes($id, 3)['postedOn'] ?? null);
    }

    #[Test]
    public function a_user_who_turns_it_off_hides_it_on_all_their_posts(): void
    {
        $id = $this->replyFromAnIphone();

        $response = $this->updateUser(2, 2, false);

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertFalse($this->attributes($response)['disclosePostedOn']);

        foreach ([null, 2, 3, 1] as $actor) {
            $attributes = $this->postAttributes($id, $actor);

            $this->assertNull($attributes['postedOn']);
            $this->assertNull($attributes['postedOnMeta']);
        }
    }

    #[Test]
    public function turning_it_back_on_shows_the_platform_again(): void
    {
        $id = $this->replyFromAnIphone();

        $this->updateUser(2, 2, false);
        $this->updateUser(2, 2, true);

        $this->assertSame('iOS 17.2', $this->postAttributes($id, 3)['postedOn'] ?? null);
    }

    #[Test]
    public function only_the_user_sees_their_choice(): void
    {
        $this->assertTrue($this->userAttributes(2, 2)['disclosePostedOn'] ?? null);
        $this->assertArrayNotHasKey('disclosePostedOn', $this->userAttributes(2, 3));
        $this->assertArrayNotHasKey('disclosePostedOn', $this->userAttributes(2, 1));
    }

    #[Test]
    public function an_admin_cannot_change_it_for_someone_else(): void
    {
        $response = $this->updateUser(2, 1, false);

        $this->assertNotSame(200, $response->getStatusCode());
        $this->assertTrue(User::query()->findOrFail(2)->disclose_posted_on);
    }

    #[Test]
    public function a_new_user_shows_it_until_they_turn_it_off(): void
    {
        $response = $this->send(
            $this->request('POST', '/api/users', [
                'authenticatedAs' => 1,
                'json' => ['data' => ['type' => 'users', 'attributes' => ['username' => 'newbie', 'email' => 'newbie@machine.local', 'password' => 'too-obscure', 'isEmailConfirmed' => true]]],
            ])
        );

        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());

        $userId = (int) json_decode((string) $response->getBody(), true)['data']['id'];

        $this->assertTrue($this->userAttributes($userId, $userId)['disclosePostedOn'] ?? null);
    }

    private function replyFromAnIphone(): int
    {
        $response = $this->send(
            $this->request('POST', '/api/posts', [
                'authenticatedAs' => 2,
                'json' => ['data' => ['type' => 'posts', 'attributes' => ['content' => 'A reply'], 'relationships' => ['discussion' => ['data' => ['type' => 'discussions', 'id' => '1']]]]],
            ])->withHeader('User-Agent', 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_2 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1')
        );

        $this->assertSame(201, $response->getStatusCode(), (string) $response->getBody());

        return (int) json_decode((string) $response->getBody(), true)['data']['id'];
    }

    private function updateUser(int $userId, int $actor, bool $disclose): ResponseInterface
    {
        return $this->send(
            $this->request('PATCH', "/api/users/$userId", [
                'authenticatedAs' => $actor,
                'json' => ['data' => ['type' => 'users', 'id' => (string) $userId, 'attributes' => ['disclosePostedOn' => $disclose]]],
            ])
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function postAttributes(int $id, ?int $actor): array
    {
        return $this->attributes($this->send($this->request('GET', "/api/posts/$id", $actor ? ['authenticatedAs' => $actor] : [])));
    }

    /**
     * @return array<string, mixed>
     */
    private function userAttributes(int $id, int $actor): array
    {
        return $this->attributes($this->send($this->request('GET', "/api/users/$id", ['authenticatedAs' => $actor])));
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(ResponseInterface $response): array
    {
        return json_decode((string) $response->getBody(), true)['data']['attributes'];
    }
}
