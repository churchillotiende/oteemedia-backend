<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ListSalaryStructures;
use Livewire\Livewire;
use Tests\TestCase;

class ListSalaryStructuresTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListSalaryStructures::class)
            ->assertStatus(200);
    }
}
