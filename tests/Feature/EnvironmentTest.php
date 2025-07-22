<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Env;
use Tests\TestCase;

class EnvironmentTest extends TestCase
{
    public function testGetEnv()
    {
        $youtube = env('YOUTUBE');

        self::assertEquals("AY Chanel", $youtube);
    }

    public function testDetaulValue()
    {
        $author = Env::get('AUTHOR', 'Alfian');

        self::assertEquals('Alfian', $author);
    }


}
