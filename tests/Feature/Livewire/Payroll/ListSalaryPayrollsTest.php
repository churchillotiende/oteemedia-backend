<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ListSalaryPayrolls;
use Livewire\Livewire;
use Tests\TestCase;

class ListSalaryPayrollsTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListSalaryPayrolls::class)
            ->assertStatus(200);
    }
}
