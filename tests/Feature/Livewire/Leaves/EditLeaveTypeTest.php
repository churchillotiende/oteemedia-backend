<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\EditLeaveType;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class EditLeaveTypeTest extends TestCase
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

    //  Ensure the component is renders successfully

    public function renders_successfully()
    {
        $this->markTestIncomplete();

        return;

        Livewire::test(EditLeaveType::class)->assertStatus(200);
    }

    public function test_can_create_record()
    {
        $leave_type = LeaveType::factory()->create();
        // Create a LeavePeriod
        $leave_period = \App\Models\LeavePeriod::factory()->create();

        // Create a LeaveType with the leave_period_id set
        $leave_type = LeaveType::factory()->create(['leave_period_id' => $leave_period->id]);

        $data = [
            'name_of_leave_type' => $leave_type->name_of_leave_type,
            'maximum_carry_over' => $leave_type->maximum_carry_over,
            'maximum_consecutive_days_taken' => $leave_type->maximum_consecutive_days_taken,
            'treat_holidays_as_leaves' => $leave_type->treat_holidays_as_leaves,
            'allow_multiple_entitlements_for_the_same_period' => $leave_type->allow_multiple_entitlements_for_the_same_period,
            'before_start_date' => $leave_type->before_start_date,
            'leave_period_id' => $leave_type->leave_period_id,
            'notes' => $leave_type->notes,
        ];

        Livewire::test(EditLeaveType::class, ['id' => $leave_type->id])
            ->set($data)
            ->call('store')
            ->assertHasNoErrors(['name_of_leave_type', 'maximum_carry_over', 'maximum_consecutive_days_taken', 'leave_period_id'])
            ->assertRedirect(route('leave.types.view'));
    }
}
