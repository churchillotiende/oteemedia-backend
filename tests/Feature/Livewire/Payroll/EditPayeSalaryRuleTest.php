<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditPayeSalaryRule;
use Livewire\Livewire;
use Tests\TestCase;

class EditPayeSalaryRuleTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditPayeSalaryRule::class)
            ->assertStatus(200);
    }
}
