<?php

namespace Tests\Feature\Livewire\Suppliers;

use App\Livewire\Supplier\EditSupplier;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class EditSupplierTest extends TestCase
{
    use RefreshDatabase;

    public ?User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /**
     * @test
     */
    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditSupplier::class)
            ->assertStatus(200);

    }

    /**
     *  @test
     */
    public function test_can_create_record(): void
    {
        $supplier = Supplier::factory()->make();
        $count = fake()->numberBetween(5, 15);

        $data = [
            'name' => $supplier->name,
            'email' => $supplier->email,
            'phone_number' => $supplier->phone_number,
            'contact_person' => $supplier->contact_person,
            'country_id' => $supplier->country_id,
            'opening_balance' => $supplier->opening_balance,
            'website' => $supplier->website,
        ];
        Livewire::test(EditSupplier::class)
            ->set($data)
            ->call('submit')
            ->assertRedirect(route('suppliers.index'));
    }
}
