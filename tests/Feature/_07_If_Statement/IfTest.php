<?php

namespace Tests\Feature\_07_If_Statement;

use Tests\TestCase;

class IfTest extends TestCase
{
    public function testIf()
    {
        $this->view("_07_If_Statement.if", ["hobbies" => []] )
            ->assertSeeText("I don't have any hobbies!", false);

        $this->view("_07_If_Statement.if", ["hobbies" => ["Coding"]] )
            ->assertSeeText("I have one hobby!");

        $this->view("_07_If_Statement.if", ["hobbies" => ["Coding", "Gaming"]] )
            ->assertSeeText("I have multiple hobbies!");
    }

}
