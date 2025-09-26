<?php

namespace Tests\Feature\_18_Include_Condition;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class IncludeConditionalTest extends TestCase
{
    public function testIncludeCondition()
    {
        $this->view("_18_Include_Condition.include-conditional", [
            "user" => [
                "name" => "Yoga",
                "owner" => true
            ]
        ])
            ->assertSeeText("Selamat Datang Owner")
            ->assertSeeText("Selamat Datang Yoga");

        $this->view("_18_Include_Condition.include-conditional", [
            "user" => [
                "name" => "Yoga",
                "owner" => false
            ]
        ])
            ->assertDontSeeText("Selamat Datang Owner")
            ->assertSeeText("Selamat Datang Yoga");
    }

}
