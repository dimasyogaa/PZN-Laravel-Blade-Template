<?php

namespace Tests\Feature\_21_CSRF;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CSRFTest extends TestCase
{

    public function testCSRF()
    {
        $this->view("_21_CSRF.csrf")
            ->assertSee("hidden")
            ->assertSee("_token");

    }


}
