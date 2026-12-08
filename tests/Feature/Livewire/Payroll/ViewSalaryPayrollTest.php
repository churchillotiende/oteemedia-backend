<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ViewSalaryPayroll;
use Livewire\Livewire;
use Tests\TestCase;

class ViewSalaryPayrollTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ViewSalaryPayroll::class)
            ->assertStatus(200);
    }
}
