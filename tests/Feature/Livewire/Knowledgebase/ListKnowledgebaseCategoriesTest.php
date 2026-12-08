<?php

namespace Tests\Feature\Livewire\Knowledgebase;

use App\Livewire\Knowledgebase\ListKnowledgebaseCategories;
use Livewire\Livewire;
use Tests\TestCase;

class ListKnowledgebaseCategoriesTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListKnowledgebaseCategories::class)
            ->assertStatus(200);
    }
}
