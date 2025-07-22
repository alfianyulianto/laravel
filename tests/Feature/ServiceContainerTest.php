<?php

namespace Tests\Feature;

use App\Data\Bar;
use App\Data\Foo;
use App\Data\Person;
use App\Services\HelloService;
use App\Services\HelloServiceIndonesia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertSame;

class ServiceContainerTest extends TestCase
{
    public function testCrateDepedency()
    {
        $foo1 = $this->app->make(Foo::class); // new Foo
        $foo2 = $this->app->make(Foo::class); // new Foo

        self::assertEquals('Foo', $foo1->foo());
        self::assertEquals('Foo', $foo2->foo());
        self::assertNotSame($foo1, $foo2);
    }

    public function testBind()
    {
//        $person = $this->app->make(Person::class); // BindingResolutionException; karena di class Person ada
        // constructionnya; new person()

        $this->app->bind(Person::class, function ($app) {
            // setiap kita memanggil Person menggunakan make(key) maka function closure ini akan di panggiil
            return new Person('Alfian', 'Yulianto');
        });

        $person1 = $this->app->make(Person::class); // closure // new Person()
        $person2 = $this->app->make(Person::class); // closure // new Person()

        self::assertEquals('Alfian', $person1->firstName);
        self::assertEquals('Yulianto', $person2->lastName);
        self::assertNotSame($person1, $person2);

    }

    public function testSingleton()
    {
        // object akan dibuat sekali dan akan dipanggil terus menerus ketika menggunakan make(key)
        $this->app->singleton(Person::class, function ($app) {
            // setiap kita memanggil Person menggunakan make(key) maka function closure ini akan di panggiil
            return new Person('Alfian', 'Yulianto');
        });

        $person1 = $this->app->make(Person::class); // new Person(); if not exists
        $person2 = $this->app->make(Person::class); // object existing
        $person3 = $this->app->make(Person::class); // object existing
        $person4 = $this->app->make(Person::class); // object existing

        self::assertEquals('Alfian', $person1->firstName);
        self::assertEquals('Yulianto', $person2->lastName);
        self::assertSame($person1, $person2);
        self::assertSame($person3, $person4);
    }

    public function testInstance()
    {
        $person = new Person('Alfian', 'Yulianto');
        // object akan dibuat sekali dan akan dipanggil terus menerus ketika menggunakan make(key)
        $this->app->instance(Person::class, $person);

        $person1 = $this->app->make(Person::class); // $person
        $person2 = $this->app->make(Person::class); // $person
        $person3 = $this->app->make(Person::class); // $person
        $person4 = $this->app->make(Person::class); // $person

        self::assertEquals('Alfian', $person1->firstName);
        self::assertEquals('Yulianto', $person2->lastName);
        self::assertSame($person1, $person2);
        self::assertSame($person3, $person4);
    }

    public function testDependencyInjection()
    {
//        // tidak akan error karena Laravel sudah tahu jika class Bar memerlukan Foo di constructor atau dependency
//        $foo = $this->app->make(Foo::class);
//        $bar = $this->app->make(Bar::class); //  ketika buat class Bar, secara otomatis Laravel akan inject kedalam
//        // constructor ketika ada dependency dan akan membuat baru
//        self::assertNotSame($foo, $bar->foo);

        $this->app->singleton(Foo::class, function ($app) {
            return new Foo();
        });

        $foo = $this->app->make(Foo::class);
        $bar = $this->app->make(Bar::class);

        self::assertEquals('Foo and Bar', $bar->bar());
        self::assertSame($foo, $bar->foo);
    }

    public function testDependencyInjectionClosure()
    {
        $this->app->singleton(Foo::class, function ($app) {
            return new Foo();
        });

        $this->app->singleton(Bar::class, function ($app) {
            // $app merupakan service container yang ada di function closure
            // ketika kita memanggil $app->make(Foo::class) berarti kita memanggl singleton Foo yang sudah di
            // deklarasikan diatas
            return new Bar($app->make(Foo::class));
        });

        $foo = $this->app->make(Foo::class);
        $bar1 = $this->app->make(Bar::class);
        $bar2 = $this->app->make(Bar::class);

        self::assertEquals('Foo and Bar', $bar1->bar());
        self::assertSame($foo, $bar1->foo);
        assertSame($bar1, $bar2);
    }

    public function testHelloService()
    {
//        $helloService = $this->app->make(HelloService::class); // error karena interface tidak bisa di instansiasi
//        assertEquals('Halo Alfian', $helloService->hello());

        // jika ada yang mengakses iinterface HelloService maka balikan class implement HelloserviceIndonesia
//        $this->app->singleton(HelloService::class, HelloServiceIndonesia::class);
        $this->app->singleton(HelloService::class, function ($app) {
            return new HelloServiceIndonesia();
        });
        
        // ketika kita memanggil class HelloService maka akan mengembalikan class implementnya yaitu
        // HelloServiceIndonesia
        $helloService = $this->app->make(HelloService::class);
        assertSame('Halo Alfian', $helloService->hello('Alfian'));
    }


}
