<?php

namespace Tests\Feature\_25_Service_Injection;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceInjectionTest extends TestCase
{
    public function testInject()
    {
        $this->view("_25_Service_Injection.service-injection", ["name" => "Yoga"])
            ->assertSeeText("Hello Yoga");
    }
}
