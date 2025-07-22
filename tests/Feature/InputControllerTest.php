<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class InputControllerTest extends TestCase
{
    public function testInput()
    {
        $this->get('/input/hello?name=Alfian')
            ->assertSeeText('Hello Alfian');

        $this->post('/input/hello', ['name' => 'Alfian'])
            ->assertSeeText('Hello Alfian');
    }

    public function testNestedIput()
    {
        $this->post('/input/hello/first', ['name' => [
            'first' => 'Alfian',
            'middle' => 'Yulianto',
            'lasy' => 'Keren'
        ]
        ])->assertSeeText('Hello Alfian');
    }


    public function testInputALl()
    {
        $this->post('/input/hello/input', ['name' => [
            'first' => 'Alfian',
            'middle' => 'Yulianto',
            'lasy' => 'Keren'
        ]
        ])->assertSeeText('name')
            ->assertSeeText('first')
            ->assertSeeText('Alfian')
            ->assertSeeText('Keren');
    }

    public function testArrayInput()
    {
        $this->post('input/hello/array', [
            'products' => [
                ['name' => 'Apple Mac Book Pro'],
                ['name' => 'Samsung Galaxy S']
            ]
        ])->assertSeeText('Apple Mac Book Pro')
            ->assertSeeText('Samsung Galaxy S');
    }

    public function testInputType()
    {
        $this->post('/input/type', [
            'name' => 'Alfian Yuliainto',
            'married' => 'true',
            'birth_date' => '2000-07-01'
        ])
            ->assertSeeText('Alfian Yuliainto')
            ->assertSeeText('true')
            ->assertSeeText('2000-07-01');
    }

    public function testFilterOnly()
    {
        $this->post('/input/filter/only', [
            'name' => [
                'first' => 'Alfian',
                'middle' => 'Yulianto',
                'last' => 'Keren'
            ],
            'admin' => true,
        ])->assertSeeText('Alfian')
            ->assertSeeText('Keren')
            ->assertDontSeeText('middle')
            ->assertDontSeeText('Yulianto');
    }

    public function testFilterExcep()
    {
        $this->post('/input/filter/except', [
            'username' => 'yulianto',
            'admin' => true,
            'passowrd' => 'rahasia'
        ])
            ->assertSeeText('yulianto')
            ->assertSeeText('rahasia')
            ->assertSeeText('username')
            ->assertDontSeeText('admin')
            ->assertDontSeeText('true');
    }

    public function testFilterMerge()
    {
        $this->post('/input/filter/merge', [
            'username' => 'yulianto',
            'admin' => 'true',
            'passowrd' => 'rahasia'
        ])->assertSeeText('false')
            ->assertDontSeeText('true');
    }


}
