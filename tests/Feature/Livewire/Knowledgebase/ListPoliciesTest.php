<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\ListPolicies;
use Livewire\Livewire;
use Tests\TestCase;

class ListPoliciesTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListPolicies::class)
            ->assertStatus(200);
    }
}
