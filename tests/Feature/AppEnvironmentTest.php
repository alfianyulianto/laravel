<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class AppEnvironmentTest extends TestCase
{
    public function testAppEnvironment()
    {
//        var_dump(App::environment()); // testing; kita menjalankan php unit maka APP_ENV akan di override oleh phpunit.xml

//        if(App::environment('testing')) {
//            self::assertTrue(true);
//        }

        if(App::environment(['testing', 'dev', 'production'])){
//            kode program
            self::assertTrue(true);
        }

    }

}
