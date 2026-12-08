<?php

namespace Tests\Feature\Livewire\Settings\Auth;

use App\Livewire\Settings\Auth\ListRoles;
use Livewire\Livewire;
use Tests\TestCase;

class ListRolesTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(ListRoles::class)
            ->assertStatus(200);
    }
}
