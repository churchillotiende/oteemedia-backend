<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditSalaryStructure;
use Livewire\Livewire;
use Tests\TestCase;

class EditSalaryStructureTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditSalaryStructure::class)
            ->assertStatus(200);
    }
}
