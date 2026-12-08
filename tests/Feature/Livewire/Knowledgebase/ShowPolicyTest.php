<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\ShowPolicy;
use Livewire\Livewire;
use Tests\TestCase;

class ShowPolicyTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ShowPolicy::class)
            ->assertStatus(200);
    }
}
