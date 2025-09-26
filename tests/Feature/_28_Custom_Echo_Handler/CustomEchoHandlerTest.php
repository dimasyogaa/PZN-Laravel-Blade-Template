<?php

namespace Tests\Feature\_28_Custom_Echo_Handler;

use App\Models\_28_\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CustomEchoHandlerTest extends TestCase
{
    public function testEcho()
    {
        $person = new Person();
        $person->name = "Yoga";
        $person->address = "Indonesia";

        $this->view("_28_Custom_Echo_Handler.echo", ["person" => $person])
            ->assertSeeText("Yoga : Indonesia");
    }
}
