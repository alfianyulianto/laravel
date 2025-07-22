<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ViewTest extends TestCase
{
    public function testView()
    {
        $this->get('/hello')
            ->assertSeeText('Hello Alfian');

        $this->get('/hello-again')
            ->assertSeeText('Hello Alfian');
    }

    public function testViewNested()
    {
        $this->get('hello-world')
            ->assertSeeText('World Alfian');
    }

    public function testWithoutRoutes()
    {
        $this->view('hello', ['name' => 'Alfian'])
            ->assertSeeText('Hello Alfian');
    }


}
