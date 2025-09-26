<?php

namespace Tests\Feature\_26_Inline_Blade_Template;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class InlineTest extends TestCase
{
    public function testInline()
    {
        $response = Blade::render('Hello {{$name}}', ['name' => 'Yoga']);
        self::assertEquals("Hello Yoga", $response);

    }
}
