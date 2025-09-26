<?php

namespace Tests\Feature\_19_Each_Once;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EachOnceTest extends TestCase
{
    public function testEach()
    {
        $this->view("_19_Each_Once.each", ["users" => [
            [
                "name" => "Yoga",
                "hobbies" => ["Coding", "Gaming"]
            ],
            [
                "name" => "Dimas",
                "hobbies" => ["Coding", "Gaming"]
            ]
        ]])
            ->assertSeeInOrder([
                ".red",
                "Yoga",
                "Coding",
                "Gaming",
                "Dimas",
                "Coding",
                "Gaming"
            ]);
    }

}
