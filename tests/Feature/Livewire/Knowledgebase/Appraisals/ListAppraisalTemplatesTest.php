<?php

namespace Tests\Feature\Livewire\Knowledgebase\Appraisals;

use App\Livewire\Knowledgebase\ListStaffEvaluations;
use Livewire;
use Tests\TestCase;

class ListAppraisalTemplatesTest extends TestCase
{
    /**
     * @test
     */
    public function renders_successfully()
    {

        $this->markTestIncomplete();

        Livewire::test(ListStaffEvaluations::class)
            ->assertstatus(200);
    }
}
