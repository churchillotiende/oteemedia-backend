<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\FirstLevelLeaveView;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Tests\TestCase;

class FirstLevelApprovalTest extends TestCase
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
    public function renders_successfully(): void
    {
        $this->markTestIncomplete();

        return;

        $leave = Leave::factory()->create();
        Livewire::test(FirstLevelLeaveView::class, ['id', $leave->id])
            ->assertStatus(200);
    }

    public function test_can_approval_leave()
    {
        $this->markTestIncomplete();

        return;

        $leave = Leave::factory()->create();

        $data = [
            'status' => 'Forwaded',
            'approver_comment' => $leave->approver_comment,
        ];

        Livewire::test(FirstLevelLeaveView::class, ['id', $leave->id])
            ->set($data)
            ->call('approveLeave')
            ->assertRedirect(route('leave.first-approval'));
    }

    public function test_can_reject_leave()
    {
        $this->markTestIncomplete();

        return;

        $leave = Leave::factory()->create();

        $data = [
            'status' => 'Rejected',
            'approver_comment' => $leave->approver_comment,
        ];

        Livewire::test(FirstLevelLeaveView::class, ['id', $leave->id])
            ->set($data)
            ->call('declineLeave')
            ->assertRedirect(route('leave.first-approval'));
    }
}
