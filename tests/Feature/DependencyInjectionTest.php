<?php

namespace Tests\Feature;

use App\Data\Bar;
use App\Data\Foo;
use Tests\TestCase;

class DependencyInjectionTest extends TestCase
{
    public function testDependency()
    {
        $foo = new Foo();
        $bar = new Bar($foo);

//        $bar->setFoo($foo); // jika menggunakna function
//        $bar->foo = $foo; // jika menggunakna attribute
        self::assertEquals('Foo and Bar', $bar->bar());
    }
}
