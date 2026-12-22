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

use DeviceDetector\ClientHints;
use DeviceDetector\DeviceDetector;
use Psr\Http\Message\ServerRequestInterface;

class PlatformResolver
{
    // Both freeze the OS version in the User-Agent, so it is only kept when a client hint confirms it.
    private const FROZEN_VERSION_OS = ['Windows', 'Mac'];

    public function resolve(ServerRequestInterface $request): ?Platform
    {
        $userAgent = $request->getHeaderLine('User-Agent');

        if ($userAgent === '') {
            return null;
        }

        $detector = new DeviceDetector($userAgent, ClientHints::factory($this->hintHeaders($request)));
        $detector->parse();

        if ($detector->isBot()) {
            return null;
        }

        $os = $detector->getOs();
        $client = $detector->getClient();

        $osName = $this->value($os['name'] ?? null);
        $osVersion = $this->value($os['version'] ?? null);

        if (in_array($osName, self::FROZEN_VERSION_OS, true) && trim($request->getHeaderLine('Sec-CH-UA-Platform-Version'), ' "') === '') {
            $osVersion = null;
        }

        $platform = new Platform(
            osName: $osName === 'Mac' ? 'macOS' : $osName,
            osVersion: $osVersion,
            osFamily: $this->value($os['family'] ?? null),
            clientName: $this->value($client['name'] ?? null),
            clientVersion: $this->value($client['version'] ?? null),
            deviceType: $this->value($detector->getDeviceName()),
            deviceBrand: $this->value($detector->getBrandName()),
            deviceModel: $this->value($detector->getModel()),
        );

        return $platform->osName === null && $platform->clientName === null ? null : $platform;
    }

    /**
     * ClientHints reads `$_SERVER`-style keys, such as `HTTP_SEC_CH_UA_PLATFORM`.
     *
     * @return array<string, string>
     */
    private function hintHeaders(ServerRequestInterface $request): array
    {
        $headers = [];

        foreach ($request->getHeaders() as $name => $values) {
            if (str_starts_with(strtolower($name), 'sec-ch-ua')) {
                $headers['HTTP_'.str_replace('-', '_', strtoupper($name))] = implode(', ', $values);
            }
        }

        return $headers;
    }

    private function value(mixed $value): ?string
    {
        if (! is_string($value) || $value === '' || $value === DeviceDetector::UNKNOWN) {
            return null;
        }

        return $value;
    }
}
