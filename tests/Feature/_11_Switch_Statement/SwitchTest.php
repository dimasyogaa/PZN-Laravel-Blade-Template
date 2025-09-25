<?php

namespace Tests\Feature\_11_Switch_Statement;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class SwitchTest extends TestCase
{
    public function testSwitch()
    {
        $this->view("_11_Switch_Statement.switch", ["value" => "A"])
            ->assertSeeText("Memuaskan");

        $this->view("_11_Switch_Statement.switch", ["value" => "B"])
            ->assertSeeText("Bagus");

        $this->view("_11_Switch_Statement.switch", ["value" => "C"])
            ->assertSeeText("Cukup");

        $this->view("_11_Switch_Statement.switch", ["value" => "D"])
            ->assertSeeText("Tidak Lulus");
    }

}
