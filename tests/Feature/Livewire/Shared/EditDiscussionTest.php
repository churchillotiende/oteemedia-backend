<?php

namespace Tests\Feature\Livewire\Shared;

use App\Livewire\Shared\EditDiscussion;
use Livewire\Livewire;
use Tests\TestCase;

class EditDiscussionTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditDiscussion::class)
            ->assertStatus(200);
    }
}
