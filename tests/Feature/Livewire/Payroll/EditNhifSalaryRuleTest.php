<?php

namespace Tests\Feature\Livewire\Payroll;

use App\Livewire\Payroll\EditNhifSalaryRule;
use Livewire\Livewire;
use Tests\TestCase;

class EditNhifSalaryRuleTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditNhifSalaryRule::class)
            ->assertStatus(200);
    }
}
