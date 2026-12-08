<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\ListLeaveTypes;
use Livewire;
use Tests\TestCase;

class ListLeaveTypesTest extends TestCase
{
    /**
     * @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        // Test the rendering of the component

        Livewire::test(ListLeaveTypes::class)
            ->assertStatus(200);
    }
}
