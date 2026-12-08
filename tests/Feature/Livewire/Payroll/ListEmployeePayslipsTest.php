<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ListEmployeePayslips;
use Livewire\Livewire;
use Tests\TestCase;

class ListEmployeePayslipsTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListEmployeePayslips::class)
            ->assertStatus(200);
    }
}
