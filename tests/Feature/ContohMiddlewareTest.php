<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ContohMiddlewareTest extends TestCase
{
    public function testMiddlewareInvalid()
    {
        $this->get('/middleware/api')
            ->assertStatus(401)
            ->assertSeeText('Access Denided');
    }

    public function testMiddlewareValid()
    {
        $this->withHeader('X-API-KEY', 'ay-blog')
            ->get('/middleware/api')
            ->assertStatus(200)
            ->assertSeeText("OK");
    }

    public function testMiddlewareGroupInvalid()
    {
        $this->get('/middleware/group')
            ->assertStatus(401)
            ->assertSeeText('Access Denided');
    }

    public function testMiddlewareGroupValid()
    {
        $this
            ->withHeader('X-API-KEY', 'ay-blog')
            ->get('/middleware/group')
            ->assertStatus(200)
            ->assertSeeText('OK');
    }

    public function testMiddlewareParameter()
    {
        $this
            ->withHeader('X-API-KEY', 'ay-blog')
            ->get('/middleware/parameter')
            ->assertStatus(200)
            ->assertSeeText('OK');
    }


}
