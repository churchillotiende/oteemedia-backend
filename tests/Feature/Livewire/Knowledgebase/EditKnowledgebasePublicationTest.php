<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\EditKnowledgebasePublication;
use Livewire\Livewire;
use Tests\TestCase;

class EditKnowledgebasePublicationTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditKnowledgebasePublication::class)
            ->assertStatus(200);
    }
}
