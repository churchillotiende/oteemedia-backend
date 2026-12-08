<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\ListKnowledgebasePublications;
use Livewire\Livewire;
use Tests\TestCase;

class ListKnowledgebasePublicationsTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;
        Livewire::test(ListKnowledgebasePublications::class)
            ->assertStatus(200);
    }
}
