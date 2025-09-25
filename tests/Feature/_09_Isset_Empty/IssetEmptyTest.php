<?php

namespace Tests\Feature\_09_Isset_Empty;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IssetEmptyTest extends TestCase
{
    public function testIssetAndEmpty()
    {
        $this->view("_09_Isset_Empty.isset-empty", [])
            ->assertDontSeeText("Hello")
            ->assertSeeText("I don't have any hobbies.", false);

        $this->view("_09_Isset_Empty.isset-empty", ["name" => "Yoga"])
            ->assertSeeText("Hello, my name is Yoga")
            ->assertSeeText("I don't have any hobbies.", false);

        $this->view("_09_Isset_Empty.isset-empty", ["name" => "Yoga", "hobbies" => ["Coding"]])
            ->assertSeeText("Hello, my name is Yoga")
            ->assertDontSeeText("I don't have any hobbies.", false);
    }
}
