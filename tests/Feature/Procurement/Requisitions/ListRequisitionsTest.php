<?php

namespace Tests\Feature\Procurement\Requisitions;

use App\Livewire\Requisitions\Requisition;
use Livewire;
use Tests\TestCase;

class ListRequisitionsTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(Requisition::class)->assertStatus(200);
    }
}
