<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RoutingTest extends TestCase
{
    public function testGet()
    {
        $this->get('/ay')
            ->assertStatus(200)
            ->assertSeeText('Hello AY Chanel');
    }

    public function testRedirect()
    {
        $this->get('/youtube')
            ->assertRedirect('/ay');
    }

    public function testFallback()
    {
        $this->get('/404')
            ->assertSeeText('404 AY Chanel');

        $this->get('/ups')
            ->assertSeeText('404 AY Chanel');

        $this->get('/tidakada')
            ->assertSeeText('404 AY Chanel');
    }

    public function testRouteParameter()
    {
        $this->get('/products/1')
            ->assertSeeText('Products : 1');

        $this->get('/products/2/items/1')
            ->assertSeeText('Products : 2, Items : 1');
    }

    public function testRouteParameterRegex()
    {
        $this->get('/categories/12345')
            ->assertSeeText('Categories : 12345');

        $this->get('/categories/salah')
            ->assertSeeText('404 AY Chanel');
    }

    public function testRouteParameterOptional()
    {
        $this->get('/users/12345')
            ->assertSeeText('Users : 12345');

        $this->get('/users')
            ->assertSeeText('Users : 404');
    }

    public function testRouteParameterConflict()
    {
        $this->get('/conflicts/budi')
            ->assertSeeText('Conflicts budi');

        $this->get('/conflicts/alfian')
            ->assertSeeText('Conflicts Alfian Yulianto');
    }

    public function testNamedRoute()
    {
        $this->get('/produk/12345')
            ->assertSeeText('Link http://localhost/products/12345');

        $this->get('/produk-redirect/12345')
            ->assertRedirect('products/12345');
    }


}
