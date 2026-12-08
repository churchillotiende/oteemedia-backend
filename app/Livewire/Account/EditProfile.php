<?php

namespace App\Livewire\Account;

use App\Models\Country;
use App\Models\Task;
use App\Models\User;
use Auth;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditProfile extends Component
{
    use WithFileUploads;

    public $user;

    public $first_name;

    public $surname;

    public $address;

    public $country;

    public $countries;

    public $gender;

    public $email;

    public $phone_number;

    public $id_number;

    public $birthday;

    public $religion;

    public $marital_status;

    public $avatar;

    public $employee_appraisals;

    public $team_appraisals;

    public ?Collection $statuses;

    public ?string $status;

    public ?string $startDate;

    public ?string $endDate;

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
        $this->user = User::where('id', auth()->user()->id)->with('roles')->first();
        $this->first_name = $this->user->first_name;
        $this->surname = $this->user->surname;
        $this->address = $this->user->address;
        $this->country = $this->user->country;
        $this->gender = $this->user->gender;
        $this->email = $this->user->email;
        $this->phone_number = $this->user->phone_number;
        $this->id_number = $this->user->id_number;
        $this->birthday = $this->user->birthday;
        $this->marital_status = $this->user->marital_status;
        // $this->avatar = $this->user->avatar;
        $this->avatar = Storage::url($this->user->avatar);
        $this->statuses = $this->getStatuses();
    }

    public function submit()
    {
        // dd($this->avatar);
        if ($this->first_name) {
            $this->user->first_name = $this->first_name;
        }
        if ($this->surname) {
            $this->user->surname = $this->surname;
        }
        if ($this->address) {
            $this->user->address = $this->address;
        }
        if ($this->country) {
            $this->user->country = $this->country;
        }
        if ($this->gender) {
            $this->user->gender = $this->gender;
        }
        if ($this->email) {
            $this->user->email = $this->email;
        }
        if ($this->phone_number) {
            $this->user->phone_number = $this->phone_number;
        }
        if ($this->id_number) {
            $this->user->id_number = $this->id_number;
        }
        if ($this->birthday) {
            $this->user->birthday = $this->birthday;
        }
        if ($this->religion) {
            $this->user->religion = $this->religion;
        }
        if ($this->marital_status) {
            $this->user->marital_status = $this->marital_status;
        }
        $this->user->save();

        session()->flash('message.success', 'User Details Saved Successfully');

        return redirect()->route('account.profile');
    }

    public function render()
    {
        $tasks = $this->getTasks();

        return view('livewire.account.edit-profile', compact('tasks'));
    }

    public function getTasks(): \Illuminate\Support\Collection
    {
        if (Auth::guest() || empty(Auth()->user()?->employee)) {
            return collect([]);
        }

        $tasks = Task::query()
            ->orderBy('project_id')
            ->with('project')
            ->when((! Auth::user()->hasPermissionTo('tasks.view')) && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('user_id', $user->id);
            })
            ->when((! Auth::user()->hasPermissionTo('tasks.view')) && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's tasks, and they are not an employee
                $q->where('id', -1);
            })
            ->orderByDesc('id')
            ->when(! empty($this->status), fn (Builder $q) => $q->where('status', 'like', "%{$this->status}%"))
            ->when(! empty($this->startDate), fn (Builder $q) => $q->whereDate('start_date', '>=', $this->startDate))
            ->when(! empty($this->endDate), fn (Builder $q) => $q->whereDate('end_date', '>=', $this->endDate))
            ->limit(10)
            ->get();

        return $tasks;
    }

    public function getStatuses(): Collection
    {
        $statuses = Task::query()
            ->select('status')
            ->distinct()
            ->get();

        return $statuses;
    }
}
