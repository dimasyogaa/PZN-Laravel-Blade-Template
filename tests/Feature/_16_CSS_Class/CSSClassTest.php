<?php

namespace Tests\Feature\_16_CSS_Class;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CSSClassTest extends TestCase
{
    public function testClass()
    {
        $this->view("_16_CSS_Class.css-class", ["hobbies" => [
            [
                "name" => "Coding",
                "love" => true
            ],
            [
                "name" => "Gaming",
                "love" => false
            ]
        ]])
            ->assertSee('<li class="red bold">Coding</li>', false)
            ->assertSee('<li class="red">Gaming</li>', false);
    }
}
