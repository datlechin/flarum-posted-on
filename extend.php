<?php

/*
 * This file is part of datlechin/flarum-posted-on.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\PostedOn;

use Flarum\Api\Context;
use Flarum\Api\Endpoint;
use Flarum\Api\Resource\PostResource;
use Flarum\Api\Resource\UserResource;
use Flarum\Api\Schema;
use Flarum\Extend;
use Flarum\Post\CommentPost;
use Flarum\Post\Post;
use Flarum\User\User;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->css(__DIR__.'/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\Model(Post::class))
        ->cast('posted_on_meta', 'array'),

    (new Extend\Model(User::class))
        ->cast('disclose_posted_on', 'boolean')
        ->default('disclose_posted_on', true),

    (new Extend\Middleware('forum'))
        ->add(Middleware\AdvertiseClientHints::class),

    (new Extend\Settings())
        ->default('datlechin-posted-on.display_mode', 'os_only')
        ->serializeToForum('postedOnDisplayMode', 'datlechin-posted-on.display_mode'),

    (new Extend\ApiResource(PostResource::class))
        ->endpoint('create', fn (Endpoint\Create $endpoint) => $endpoint->after(Api\RecordPlatform::class))
        ->fields(function () {
            $whenDisclosed = new Api\WhenDisclosed();

            return [
                Schema\Str::make('postedOn')
                    ->nullable()
                    ->visible(fn (Post $post) => $post instanceof CommentPost)
                    ->get(fn (Post $post) => $whenDisclosed($post, fn (Post $post) => $post->posted_on)),
                Schema\Arr::make('postedOnMeta')
                    ->nullable()
                    ->visible(fn (Post $post) => $post instanceof CommentPost)
                    ->get(fn (Post $post) => $whenDisclosed($post, fn (Post $post) => $post->posted_on_meta)),
            ];
        }),

    (new Extend\ApiResource(UserResource::class))
        ->fields(fn () => [
            Schema\Boolean::make('disclosePostedOn')
                ->property('disclose_posted_on')
                ->visible(fn (User $user, Context $context) => $context->getActor()->id === $user->id)
                ->writable(fn (User $user, Context $context) => $context->getActor()->id === $user->id),
        ]),
];
