<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Env;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use function PHPUnit\Framework\assertSame;

class FacadesTest extends TestCase
{
    public function testConfig()
    {
        $config1 = config('contoh.author.first');
        $config2 = Config::get('contoh.author.first');

        self::assertSame($config1, $config2);

        var_dump(Config::all());
    }

    public function testConfigDependency()
    {
        $config = $this->app->make('config');
        $firstName1 = $config->get('contoh.author.first');
        $firstName2 = Config::get('contoh.author.first');
        $firstName3 = config('contoh.author.first');

        self::assertSame($firstName1, $firstName2);
        assertSame($firstName2, $firstName3);
    }

    public function testConfigMock()
    {
//        Log::shouldReceive();
//        App::shouldReceive();

        Config::shouldReceive('get')
            ->with('contoh.author.first')
            ->andReturn('Alfian Keren');

        $firstName = Config::get('contoh.author.first');
        self::assertSame('Alfian Keren', $firstName);
    }


}
