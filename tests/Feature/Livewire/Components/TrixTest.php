<?php

namespace Tests\Feature\Livewire\Components;

use App\Livewire\Components\Trix;
use Livewire\Livewire;
use Tests\TestCase;

class TrixTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        Livewire::test(Trix::class)
            ->assertStatus(200);
    }
}
