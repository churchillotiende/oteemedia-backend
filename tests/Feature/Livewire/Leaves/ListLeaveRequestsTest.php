<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\ListRequests;
use Livewire;
use Tests\TestCase;

class ListLeaveRequestsTest extends TestCase
{
    /**
     *  @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListRequests::class)
            ->assertStatus(200);
    }
}
