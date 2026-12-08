<?php

namespace Tests\Feature\Livewire\Knowledgebase\Appraisals;

use App\Livewire\Knowledgebase\ListStaffEvaluations;
use Livewire;
use Tests\TestCase;

class ListStaffEvaluationsTest extends TestCase
{
    /**
     * @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListStaffEvaluations::class)
            ->assertStatus(200);
    }
}
