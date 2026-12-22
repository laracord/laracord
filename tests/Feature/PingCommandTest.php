<?php

namespace Tests\Feature;

use Tests\TestCase;

class PingCommandTest extends TestCase
{
    public function test_the_bot_replies_to_a_ping(): void
    {
        $this->say('!ping')->assertMessageSent('Ping? Pong!');
    }

    public function test_the_resources_can_be_viewed(): void
    {
        $this->say('!ping')->click('Laracord Resources');

        $this->assertMessageSent('Check out the resources below', ephemeral: true);
    }
}
