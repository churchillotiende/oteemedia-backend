<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\FirstLevelApproval;
use Livewire;
use Tests\TestCase;

class ListFirstLevelApprovalsTest extends TestCase
{
    /**
     * @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(FirstLevelApproval::class)
            ->assertStatus(200);
    }
}
