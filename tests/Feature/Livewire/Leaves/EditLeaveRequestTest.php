<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\ManageLeave;
use App\Models\FirstLevelApproval;
use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class EditLeaveRequestTest extends TestCase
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

        Livewire::test(ManageLeave::class)->assertStatus(200);
    }

    public function test_can_create_record(): void
    {
        $this->markTestIncomplete();

        return;

        $leave_request = Leave::factory()->create();

        $data = [
            'leave_type' => $leave_request->leave_type,
            'employee_id' => $leave_request->employee_id,
            'start_date' => Carbon::now()->toDateString(), // Set today's date or a valid date
            'end_date' => Carbon::now()->addDays(1)->toDateString(), // En
            'no_of_days' => $leave_request->no_of_days,
            'emp_id' => $leave_request->emp_id,
            'delegated_to' => $leave_request->delegated_to,
            'applicants_comment' => $leave_request->comments,
            // 'leave_period' => $leave_request->leave_period,
            'number_of_remaining_days' => $leave_request->number_of_days_remaining,
        ];

        Livewire::test(ManageLeave::class)
            ->set($data)
            ->call('store')
            ->assertHasNoErrors(['employee', 'leave_type', 'employee_id', 'start_date', 'end_date', 'no_of_days', 'emp_id', 'delegated_to', 'comments', 'leave_reason', 'number_of_days_remaining'])
            ->assertRedirect(route('leave.requests.view'));

        //========================================================//
        // Requests from leaves table automatically added
        // to the first_level_approvals table
        //========================================================//

        $first_level_approval = FirstLevelApproval::factory()->create();

        $data = [
            'employee_id' => $first_level_approval->employee_id,
            'emp_id' => $first_level_approval->emp_id,
            'applicants_comment' => $first_level_approval->leave_reason,
            'leave_type' => $first_level_approval->leave_type,
            'start_date' => Carbon::now()->toDateString(), // Set today's date or a valid date
            'end_date' => Carbon::now()->addDays(1)->toDateString(), // En
            'no_of_days' => $first_level_approval->no_of_days,
            'delegated_to' => $first_level_approval->delegated_to,
        ];

        Livewire::test(ManageLeave::class)
            ->set($data)
            ->call('store')
            ->assertHasNoErrors(['employee_id', 'emp_id', 'applicants_comment', 'leave_type', 'start_date', 'end_date', 'no_of_days', 'delegated_to'])
            ->assertRedirect(route('leave.requests.view'));
    }
}
