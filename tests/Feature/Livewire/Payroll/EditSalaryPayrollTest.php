<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditSalaryPayroll;
use Livewire\Livewire;
use Tests\TestCase;

class EditSalaryPayrollTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditSalaryPayroll::class)
            ->assertStatus(200);
    }
}
