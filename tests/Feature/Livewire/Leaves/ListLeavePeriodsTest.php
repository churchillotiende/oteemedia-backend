<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\ListLeavePeriods;
use Livewire;
use Tests\TestCase;

class ListLeavePeriodsTest extends TestCase
{
    /**
     * @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        Livewire::test(ListLeavePeriods::class)
            ->assertStatus(200);
    }
}
