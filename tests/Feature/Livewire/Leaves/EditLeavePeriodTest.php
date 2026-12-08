<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\EditLeavePeriod;
use App\Models\LeavePeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class EditLeavePeriodTest extends TestCase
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

        Livewire::test(EditLeavePeriod::class)->assertStatus(200);
    }

    public function test_can_create_record()
    {
        $leave_period = LeavePeriod::factory()->create();

        $data = [
            'leave_period_name' => $leave_period->leave_period_name,
            'leave_period_start_date' => $leave_period->leave_period_start_date,
            'leave_period_end_date' => $leave_period->leave_period_end_date,
            'leave_period_status' => $leave_period->leave_period_status,
        ];
        $response = Livewire::test(EditLeavePeriod::class, ['id' => $leave_period->id])
            ->set($data)
            ->call('store');
        $response->assertHasNoErrors($data);
        $response->assertRedirect(route('leave.periods.view'));
    }
}
