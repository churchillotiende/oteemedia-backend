<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ListEmployeeP9s;
use Livewire\Livewire;
use Tests\TestCase;

class ListEmployeeP9sTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListEmployeeP9s::class)
            ->assertStatus(200);
    }
}
