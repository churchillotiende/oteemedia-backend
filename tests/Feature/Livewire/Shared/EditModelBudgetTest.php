<?php

namespace Tests\Feature\Livewire\Shared;

use App\Livewire\Shared\EditModelBudget;
use Livewire\Livewire;
use Tests\TestCase;

class EditModelBudgetTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditModelBudget::class)
            ->assertStatus(200);
    }
}
