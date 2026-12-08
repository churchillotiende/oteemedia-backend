<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\EditPolicy;
use Livewire\Livewire;
use Tests\TestCase;

class EditPolicyTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditPolicy::class)
            ->assertStatus(200);
    }
}
