<?php

/*
 * This file is part of datlechin/flarum-posted-on.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\PostedOn\Api;

use Closure;
use Flarum\Post\Post;
use Illuminate\Database\Eloquent\Collection;

/**
 * Returns a post's value only if its author shows their platform. The value is deferred
 * so that the authors of every post in the response are loaded in one query.
 */
class WhenDisclosed
{
    /** @var list<Post> */
    private array $pending = [];

    /**
     * @param  Closure(Post): mixed  $value
     */
    public function __invoke(Post $post, Closure $value): Closure
    {
        $this->pending[] = $post;

        return function () use ($post, $value) {
            if ($this->pending) {
                (new Collection($this->pending))->loadMissing('user');
                $this->pending = [];
            }

            return $post->user === null || $post->user->disclose_posted_on ? $value($post) : null;
        };
    }
}
