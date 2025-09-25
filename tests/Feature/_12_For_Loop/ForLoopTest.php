<?php

namespace Tests\Feature\_12_For_Loop;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ForLoopTest extends TestCase
{
    public function testFor()
    {
        $this->view("_12_For_Loop.for", ["limit" => 10])
            ->assertSeeText("0")
            ->assertSeeText("1")
            ->assertSeeText("2")
            ->assertSeeText("3")
            ->assertSeeText("4")
            ->assertSeeText("5")
            ->assertSeeText("6")
            ->assertSeeText("7")
            ->assertSeeText("8")
            ->assertSeeText("9");
    }

    public function testForEach()
    {
        $this->view("_12_For_Loop.foreach", ["hobbies" => ["Coding", "Gaming"]])
            ->assertSeeText("Coding")
            ->assertSeeText("Gaming");
    }

    public function testForElse()
    {
        $this->view("_12_For_Loop.forelse", ["hobbies" => ["Coding", "Gaming"]])
            ->assertSeeText("Coding")
            ->assertSeeText("Gaming")
            ->assertDontSeeText("Tidak Punya Hobby");

        $this->view("_12_For_Loop.forelse", ["hobbies" => []])
            ->assertDontSeeText("Coding")
            ->assertDontSeeText("Gaming")
            ->assertSeeText("Tidak Punya Hobby");
    }
}
