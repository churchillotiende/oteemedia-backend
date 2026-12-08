<?php

namespace App\Livewire\Travel;

use App\Models\Country;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\EmployeeTravel;
use App\Models\Project;
use App\Models\Travel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;

class CreateTravel extends Component
{
    public $countries;

    public $employees;

    public $projects;

    public $employee_id = [];

    public $email;

    public $staff;

    public $programme;

    public $project_id;

    public $nationality;

    public $phone;

    public $travel_date;

    public $approval_date;

    public $passport;

    public $country;

    public $state;

    public $visited_party;

    public $visited_party_phone;

    public $donor;

    public $hotel_name;

    public $hotel_contact;

    public $hotel_address;

    public $kin_name;

    public $kin_relationship;

    public $kin_contact;

    public $travel_purpose;

    public $blood_group;

    public $visited_again;

    public $speak_local_language;

    public $country_experience;

    public $security_awareness;

    public $travel_refusal;

    public $allergies;

    public $dietary_needs;

    public $medical_conditions;

    public $donors;

    public $reference_no;

    protected $rules = [
        'travel_date' => 'required',
    ];

    protected $messages = [
        'travel_date.required' => 'This field cannot be empty.',
    ];

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
        $this->employees = Employee::orderBy('name')->get();
        $this->projects = Project::orderBy('name')->get();
        $this->donors = Donor::orderBy('name')->get();
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            Log::info('Save travel');
            $count = Travel::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_no = 'TRL'.$rno;
            Log::info('Save travel 1');
            $travel = Travel::create([
                'user_id' => auth()->user()->id,
                'email' => auth()->user()->email,
                'staff' => $this->staff,
                'programme' => $this->programme,
                'project_id' => $this->project_id,
                'nationality' => $this->nationality,
                'phone' => $this->phone,
                'travel_date' => $this->travel_date,
                'passport_number' => $this->passport,
                'country' => $this->country,
                'state' => $this->state,
                'visited_party' => $this->visited_party,
                'visited_party_phone' => $this->visited_party_phone,
                'donor' => $this->donor,
                'hotel_name' => $this->hotel_name,
                'hotel_contact' => $this->hotel_contact,
                'hotel_address' => $this->hotel_address,
                'kin_name' => $this->kin_name,
                'kin_relationship' => $this->kin_relationship,
                'kin_contact' => $this->kin_contact,
                'travel_purpose' => $this->travel_purpose,
                'blood_group' => $this->blood_group,
                'visited_again' => $this->visited_again,
                'speak_local_language' => $this->speak_local_language,
                'country_experience' => $this->country_experience,
                'security_awareness' => $this->security_awareness,
                'travel_refusal' => $this->travel_refusal,
                'approval_date' => $this->approval_date,
                'allergies' => $this->allergies,
                'dietary_needs' => $this->dietary_needs,
                'medical_conditions' => $this->medical_conditions,
                'reference_no' => $this->reference_no,
            ]);

            EmployeeTravel::create([
                'employee_id' => auth()->user()->id,
                // "employee_id" => 1,
                'travel_id' => $travel->id,
            ]);

            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            Log::info('Error when saving travel details:'.$th);

            return;
        }
        session()->flash('message.success', 'Travel details saved successfully');

        return redirect()->route('travel.list');
    }

    public function render()
    {
        return view('livewire.travel.create-travel');
    }
}
