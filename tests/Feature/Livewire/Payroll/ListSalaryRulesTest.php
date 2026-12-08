<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\ListSalaryRules;
use Livewire\Livewire;
use Tests\TestCase;

class ListSalaryRulesTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListSalaryRules::class)
            ->assertStatus(200);
    }
}
