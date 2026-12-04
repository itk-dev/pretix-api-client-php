<?php

namespace ItkDev\Pretix\Api;

use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
abstract class AbstractClientTest extends TestCase
{
    private array $clientOptions;

    private ?Client $client = null;

    protected function setUp(): void
    {
        $this->clientOptions = [
            'url' => getenv('PRETIX_URL'),
            'organizer' => getenv('PRETIX_ORGANIZER'),
            'api_token' => getenv('PRETIX_API_TOKEN'),
        ];
    }

    protected function client(): Client
    {
        $this->client ??= new Client($this->clientOptions);

        return $this->client;
    }
}
