<?php

namespace Tests\Feature\Livewire\Account;

use App\Livewire\Account\EditProfile;
use Livewire\Livewire;
use Tests\TestCase;

class EditProfileTest extends TestCase
{
    /** @test */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditProfile::class)
            ->assertStatus(200);
    }
}
