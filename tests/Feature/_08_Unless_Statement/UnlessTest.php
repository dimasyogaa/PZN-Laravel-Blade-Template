<?php

namespace Tests\Feature\_08_Unless_Statement;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UnlessTest extends TestCase
{
    public function testUnless()
    {
        $this->view("_08_Unless_Statement.unless", ["isAdmin" => true])
            ->assertDontSeeText("You are not admin.");

        $this->view("_08_Unless_Statement.unless", ["isAdmin" => false])
            ->assertSeeText("You are not admin.");
    }

}
