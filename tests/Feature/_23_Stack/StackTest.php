<?php

namespace Tests\Feature\_23_Stack;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StackTest extends TestCase
{
    public function testStack()
    {
        $this->view("_23_Stack.stack", [])
            ->assertSeeInOrder([
                "third.js",
                "first.js",
                "second.js"
            ]);

    }
}
