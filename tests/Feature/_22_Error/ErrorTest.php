<?php

namespace Tests\Feature\_22_Error;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ErrorTest extends TestCase
{
    public function testError()
    {
        $errors = [
            "name" => "Name is required",
            "password" => "Password is required"
        ];

        $this->withViewErrors($errors)
            ->view("_22_Error.error", [])
            ->assertSeeText("Name is required")
            ->assertSeeText("Password is required");

    }
}
