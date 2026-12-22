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

use Datlechin\PostedOn\PlatformResolver;
use Flarum\Api\Context;
use Flarum\Post\CommentPost;

class RecordPlatform
{
    public function __construct(
        protected PlatformResolver $resolver,
    ) {
    }

    public function __invoke(Context $context, mixed $post): mixed
    {
        if (! $post instanceof CommentPost) {
            return $post;
        }

        $platform = $this->resolver->resolve($context->request);

        if ($platform === null) {
            return $post;
        }

        $post->posted_on = $platform->osLabel();
        $post->posted_on_meta = $platform->toArray();
        $post->save();

        return $post;
    }
}
