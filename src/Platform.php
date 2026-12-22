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

final class Platform
{
    public function __construct(
        public readonly ?string $osName = null,
        public readonly ?string $osVersion = null,
        public readonly ?string $osFamily = null,
        public readonly ?string $clientName = null,
        public readonly ?string $clientVersion = null,
        public readonly ?string $deviceType = null,
        public readonly ?string $deviceBrand = null,
        public readonly ?string $deviceModel = null,
    ) {
    }

    /**
     * @return array{
     *     os: array{name: string, version: ?string, family: ?string}|null,
     *     client: array{name: string, version: ?string}|null,
     *     device: array{type: ?string, brand: ?string, model: ?string},
     * }
     */
    public function toArray(): array
    {
        return [
            'os' => $this->osName !== null ? [
                'name' => $this->osName,
                'version' => $this->osVersion,
                'family' => $this->osFamily,
            ] : null,
            'client' => $this->clientName !== null ? [
                'name' => $this->clientName,
                'version' => $this->clientVersion,
            ] : null,
            'device' => [
                'type' => $this->deviceType,
                'brand' => $this->deviceBrand,
                'model' => $this->deviceModel,
            ],
        ];
    }

    public function osLabel(): ?string
    {
        if ($this->osName === null) {
            return null;
        }

        return $this->osVersion !== null ? "$this->osName $this->osVersion" : $this->osName;
    }
}
