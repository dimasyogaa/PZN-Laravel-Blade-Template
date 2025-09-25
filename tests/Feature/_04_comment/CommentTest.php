<?php

namespace Tests\Feature\_04_comment;

use Tests\TestCase;

class CommentTest extends TestCase
{
    public function testComment()
    {
        $this->view("_04_Comment.comment", [])
            ->assertSeeText("Comment")
            ->assertDontSeeText("Yoga");
    }

}
