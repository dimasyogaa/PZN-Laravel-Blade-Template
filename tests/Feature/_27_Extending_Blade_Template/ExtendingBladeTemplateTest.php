<?php

namespace Tests\Feature\_27_Extending_Blade_Template;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ExtendingBladeTemplateTest extends TestCase
{
    public function testExtending()
    {

        $this->view("_27_Extending_Blade_Template.extending", ["name" => "Yoga"])
            ->assertSeeText("Hello Yoga");
    }
}
