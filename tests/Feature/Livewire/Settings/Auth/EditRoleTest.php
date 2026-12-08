<?php

namespace Tests\Feature\Livewire\Settings\Auth;

use App\Livewire\Settings\Auth\EditRole;
use Livewire\Livewire;
use Tests\TestCase;

class EditRoleTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditRole::class)
            ->assertStatus(200);
    }
}
