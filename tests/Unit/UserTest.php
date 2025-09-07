<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function testIndex() : void
    {
        // $response = $this->call('GET', '/users');
        $response = $this->get('/users');
        // $this->assertTrue(true);

        $response->assertStatus(200);
    }
}
