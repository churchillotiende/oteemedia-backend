<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditEmployeeSalaryRules;
use Livewire\Livewire;
use Tests\TestCase;

class EditEmployeeSalaryRulesTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditEmployeeSalaryRules::class)
            ->assertStatus(200);
    }
}
