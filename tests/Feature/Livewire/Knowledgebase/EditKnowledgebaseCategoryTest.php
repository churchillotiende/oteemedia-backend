<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\EditKnowledgebaseCategory;
use Livewire\Livewire;
use Tests\TestCase;

class EditKnowledgebaseCategoryTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditKnowledgebaseCategory::class)
            ->assertStatus(200);
    }
}
