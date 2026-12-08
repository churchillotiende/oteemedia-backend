<?php

namespace Tests\Feature\Livewire\Leaves;

use App\Livewire\Employees\Leave\FinalLevelLeaveView;
use App\Mail\FinalLevelLeaveApproval;
use App\Mail\FinalLevelLeaveRejection;
use App\Models\FirstLevelApproval;
use App\Models\Leave;
use App\Models\User;
use App\Notifications\FinalLevelLeaveApproval as NotificationsFinalLevelLeaveApproval;
use App\Notifications\FinalLevelLeaveRejection as NotificationsFinalLevelLeaveRejection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire;
use Mail;
use Notification;
use Tests\TestCase;

class FinalLevelApprovalTest extends TestCase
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

        $leave = FirstLevelApproval::factory()->create();

        Livewire::test(FinalLevelLeaveView::class, ['id', $leave->id])->assertStatus(200);
    }

    public function test_can_reject_leave()
    {
        $this->markTestIncomplete();

        return;

        $leave = FirstLevelApproval::factory()->create();

        $request = Leave::find($leave->leave_id);

        $data = [
            'status' => 'Declined',
            'approver_comment' => $leave->approver_comment,
        ];

        Livewire::test(FinalLevelLeaveView::class, ['id', 1])
            ->set($data)
            ->call('declineLeave')
            ->assertRedirect(route('leave.final-approval'));

        $this->assertDatabaseHas('leaves', [
            'id' => $request->id,
            'status' => 'Declined',
            'final_approver_comment' => $leave->approver_comment,
        ]);

        // Assert rejection emails were sent to both the employee and the authenticated user
        Mail::assertSent(FinalLevelLeaveRejection::class, function ($mail) use ($firstLevelApproval) {
            return $mail->hasTo($firstLevelApproval->employee->email) && $mail->hasTo(auth()->user()->email);
        });

        // Assert notifications were sent to both the employee and the authenticated user
        Notification::assertSentTo([$firstLevelApproval->employee, auth()->user()], NotificationsFinalLevelLeaveRejection::class);
    }

    public function test_can_approve_leave()
    {
        $this->markTestIncomplete();

        return;

        $leave = FirstLevelApproval::factory()->create();

        $request = Leave::find($leave->leave_id);

        $data = [
            'status' => 'Approved',
            'approver_comment' => $leave->approver_comment,
        ];

        Livewire::test(FinalLevelLeaveView::class, ['id', 1])
            ->set($data)
            ->call('approveLeave')
            ->assertRedirect(route('leave.final-approval'));

        $this->assertDatabaseHas('leaves', [
            'id' => $request->id,
            'status' => 'Approved',
            'final_approver_comment' => $leave->approver_comment,
        ]);

        // Assert emails were sent to both the employee and the authenticated user
        Mail::assertSent(FinalLevelLeaveApproval::class, function ($mail) use ($firstLevelApproval) {
            return $mail->hasTo($firstLevelApproval->employee->email) && $mail->hasTo(auth()->user()->email);
        });

        // Assert notifications were sent to both the employee and the authenticated user
        Notification::assertSentTo([$firstLevelApproval->employee, auth()->user()], NotificationsFinalLevelLeaveApproval::class);
    }
}
