<?php

namespace ItkDev\Pretix\Api;

/**
 * @internal
 *
 * @coversNothing
 */
class OrganizerTest extends AbstractClientTest
{
    public function testGetOrganizers(): void
    {
        $organizers = $this->client()->getOrganizers();

        $this->assertSame(1, $organizers->count());
        $this->assertCount(1, $organizers);
    }

    public function testGetOrganizer(): void
    {
        $organizer = $this->client()->getOrganizer('pretix-api-client');

        $this->assertSame('pretix-api-client', $organizer->getName());
    }
}
