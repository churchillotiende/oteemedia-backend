<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditNssfSalaryRule;
use Livewire\Livewire;
use Tests\TestCase;

class EditNssfSalaryRuleTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditNssfSalaryRule::class)
            ->assertStatus(200);
    }
}
