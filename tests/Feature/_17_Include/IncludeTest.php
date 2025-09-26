<?php

namespace Tests\Feature\_17_Include;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IncludeTest extends TestCase
{
    public function testInclude()
    {
        $this->view("_17_Include.include", [])
            ->assertSeeText("Programmer Zaman Now")
            ->assertSeeText("Selamat Datang di Website Kami")
            ->assertSeeText("Selamat Datang di Web");

        $this->view("_17_Include.include", ["title" => "Yoga"])
            ->assertSeeText("Yoga")
            ->assertSeeText("Selamat Datang di Website Kami")
            ->assertSeeText("Selamat Datang di Web");
    }

}
