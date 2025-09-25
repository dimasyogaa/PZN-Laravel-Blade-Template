<?php

namespace Tests\Feature\_13_Raw_PHP;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RawPHPTest extends TestCase
{
    public function testRaw()
    {
        $this->view("_13_Raw_PHP.raw", [])
            ->assertSeeText("Yoga")
            ->assertSeeText("Indonesia");

    }
}
