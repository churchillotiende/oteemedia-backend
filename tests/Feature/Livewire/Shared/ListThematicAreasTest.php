<?php

namespace Tests\Feature\Livewire\Shared;

use App\Livewire\Shared\ListThematicAreas;
use Livewire\Livewire;
use Tests\TestCase;

class ListThematicAreasTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListThematicAreas::class)
            ->assertStatus(200);
    }
}
