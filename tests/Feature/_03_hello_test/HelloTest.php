<?php

namespace Tests\Feature\_03_hello_test;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HelloTest extends TestCase
{
    public function testHello()
    {
        $this->get('/hello')
            ->assertSeeText("Yoga");
   }

    public function testHelloWorld()
    {
        $this->get('/world')
            ->assertSeeText("Yoga");
    }

    // without routing
    public function testHelloView()
    {
        $this->view('_03_Menampilkan_View.hello', ['name' => 'Yoga'])
            ->assertSeeText("Yoga");
    }

    public function testHelloWorldView()
    {
        $this->view('_03_Menampilkan_View.hello.world', ['name' => 'Yoga'])
            ->assertSeeText("Yoga");
    }
}
