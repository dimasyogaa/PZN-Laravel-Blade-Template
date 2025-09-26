<?php

namespace Tests\Feature\_20_Forms;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FormTest extends TestCase
{
    public function testForm()
    {
        $this->view("_20_Forms.form", ["user" => [
            "premium" => true,
            "name" => "Yoga",
            "admin" => true
        ]])
            ->assertSee("checked")
            ->assertSee("Yoga")
            ->assertDontSee("readonly");

        $this->view("_20_Forms.form", ["user" => [
            "premium" => false,
            "name" => "Yoga",
            "admin" => false
        ]])
            ->assertDontSee("checked")
            ->assertSee("Yoga")
            ->assertSee("readonly");
    }
}
