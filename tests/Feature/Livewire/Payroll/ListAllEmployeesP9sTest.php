<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ListAllEmployeesP9s;
use Livewire\Livewire;
use Tests\TestCase;

class ListAllEmployeesP9sTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListAllEmployeesP9s::class)
            ->assertStatus(200);
    }
}
