<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditSalaryRule;
use Livewire\Livewire;
use Tests\TestCase;

class EditSalaryRuleTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditSalaryRule::class)
            ->assertStatus(200);
    }
}
