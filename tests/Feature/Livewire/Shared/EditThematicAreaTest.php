<?php

namespace Tests\Feature\Livewire\Shared;

use App\Livewire\Shared\EditThematicArea;
use Livewire\Livewire;
use Tests\TestCase;

class EditThematicAreaTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditThematicArea::class)
            ->assertStatus(200);
    }
}
