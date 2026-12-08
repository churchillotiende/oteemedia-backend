<?php

namespace App\Livewire\Director;

use App\Models\Director\BoardMember;
use App\Models\Employees\Settings\Gender;
use Illuminate\Support\Collection;
use Livewire\Component;

class EditBoardMember extends Component
{
    public BoardMember $member;

    public ?string $name;

    public ?string $email;

    public ?string $phone_number;

    public ?string $organization;

    public ?int $gender_id;

    public ?Collection $genders;

    public function getGenders()
    {
        $genders = Gender::query()
            ->select('id', 'name')
            ->distinct('name')
            ->get();

        return $genders;
    }

    protected function rules(): array
    {

        return [
            'name' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'required|string',
            'organization' => 'nullable|string',
            'gender_id' => 'nullable|int',

        ];
    }

    public function render()
    {
        return view('livewire.director.edit-board-member');
    }

    public function mount(?int $member_id = null): void
    {
        $this->member = $member_id ? BoardMember::findOrFail($member_id) : new BoardMember;

        $this->name = $this->member->name;
        $this->email = $this->member->email;
        $this->phone_number = $this->member->phone_number;
        $this->organization = $this->member->organization;
        $this->gender_id = $this->member->gender_id ?? -1;

        $selectedMemberIds = \DB::table('minutes')
            ->where('user_id', $this->member->id)
            ->pluck('id')->toArray();

        $this->genders = $this->getGenders();

    }

    public function submit()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $this->member->name = $this->name;
            $this->member->email = $this->email;
            $this->member->phone_number = $this->phone_number;
            $this->member->organization = $this->organization;
            $this->member->gender_id = $this->gender_id;
            $this->member->user_id = 1;

            $this->member->save();

            \DB::commit();

        } catch (\Exception $e) {
            \DB::rollback();
            throw $e;
        }

        return redirect()->route('board_members.index')->with('message.success', 'Member added successfully');

    }
}
