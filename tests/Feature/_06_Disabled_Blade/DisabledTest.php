<?php

namespace Tests\Feature\_06_Disabled_Blade;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DisabledTest extends TestCase
{
    public function testDisabled()
    {
        $this->view("_06_Disabled_Blade.disabled", ["name" => "Yoga"])
            ->assertDontSeeText("Yoga")
            ->assertSeeText('Hello {{ $name }}');

    }

}
