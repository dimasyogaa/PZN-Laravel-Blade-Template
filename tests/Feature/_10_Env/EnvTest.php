<?php

namespace Tests\Feature\_10_Env;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EnvTest extends TestCase
{
    public function testEnv()
    {
        $this->view("_10_Env.env", [])
            ->assertSeeText("This is test environment");
    }
}
