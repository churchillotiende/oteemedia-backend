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

class EditTravel extends Component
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

    public $travel;

    public $allergies;

    public $dietary_needs;

    public $medical_conditions;

    public $donors;

    public $reference_no;

    public function mount($id)
    {
        $this->countries = Country::orderBy('name')->get();
        $this->employees = Employee::orderBy('name')->get();
        $this->projects = Project::orderBy('name')->get();
        $this->donors = Donor::orderBy('name')->get();

        $this->travel = Travel::findorfail($id);
        $this->email = $this->travel->email;
        $this->staff = $this->travel->staff;
        $this->programme = $this->travel->programme;
        $this->project_id = $this->travel->project_id;
        $this->nationality = $this->travel->nationality;
        $this->phone = $this->travel->phone;
        $this->travel_date = $this->travel->travel_date;
        $this->passport = $this->travel->passport_number;
        $this->country = $this->travel->country;
        $this->state = $this->travel->state;
        $this->visited_party = $this->travel->visited_party;
        $this->visited_party_phone = $this->visited_party_phone;
        $this->donor = $this->travel->donor;
        $this->hotel_name = $this->travel->hotel_name;
        $this->hotel_contact = $this->travel->hotel_contact;
        $this->hotel_address = $this->travel->hotel_address;
        $this->kin_name = $this->travel->kin_name;
        $this->kin_relationship = $this->travel->kin_relationship;
        $this->kin_contact = $this->travel->kin_contact;
        $this->travel_purpose = $this->travel->travel_purpose;
        $this->blood_group = $this->travel->blood_group;
        $this->visited_again = $this->travel->visited_again;
        $this->speak_local_language = $this->travel->speak_local_language;
        $this->country_experience = $this->travel->country_experience;
        $this->security_awareness = $this->travel->security_awareness;
        $this->travel_refusal = $this->travel->travel_refusal;
        $this->approval_date = $this->travel->approval_date;
        $this->allergies = $this->travel->allergies;
        $this->medical_conditions = $this->travel->medical_conditions;
        $this->dietary_needs = $this->travel->dietary_needs;
        // $this->reference_no = $this->travel->reference_no;
    }

    public function render()
    {
        return view('livewire.travel.edit-travel');
    }

    public function submit()
    {

        try {
            DB::beginTransaction();
            if ($this->email) {
                $this->travel->email = $this->email;
            }

            if ($this->staff) {
                $this->travel->staff = $this->staff;
            }

            if ($this->programme) {
                $this->travel->programme = $this->programme;
            }

            if ($this->project_id) {
                $this->travel->project_id = $this->project_id;
            }

            if ($this->nationality) {
                $this->travel->nationality = $this->nationality;
            }

            if ($this->phone) {
                $this->travel->phone = $this->phone;
            }

            if ($this->travel_date) {
                $this->travel->travel_date = $this->travel_date;
            }

            if ($this->passport) {
                $this->travel->passport_number = $this->passport;
            }

            if ($this->country) {
                $this->travel->country = $this->country;
            }

            if ($this->state) {
                $this->travel->state = $this->state;
            }

            if ($this->visited_party) {
                $this->travel->visited_party = $this->visited_party;
            }

            if ($this->visited_party_phone) {
                $this->travel->visited_party_phone = $this->visited_party_phone;
            }

            if ($this->donor) {
                $this->travel->donor = $this->donor;
            }

            if ($this->hotel_name) {
                $this->travel->hotel_name = $this->hotel_name;
            }

            if ($this->hotel_contact) {
                $this->travel->hotel_contact = $this->hotel_contact;
            }

            if ($this->hotel_address) {
                $this->travel->hotel_address = $this->hotel_address;
            }

            if ($this->kin_name) {
                $this->travel->kin_name = $this->kin_name;
            }

            if ($this->kin_relationship) {
                $this->travel->kin_relationship = $this->kin_relationship;
            }

            if ($this->kin_contact) {
                $this->travel->kin_contact = $this->kin_contact;
            }

            if ($this->travel_purpose) {
                $this->travel->travel_purpose = $this->travel_purpose;
            }

            if ($this->blood_group) {
                $this->travel->blood_group = $this->blood_group;
            }

            if ($this->visited_again) {
                $this->travel->visited_again = $this->visited_again;
            }

            if ($this->speak_local_language) {
                $this->travel->speak_local_language = $this->speak_local_language;
            }

            if ($this->country_experience) {
                $this->travel->country_experience = $this->country_experience;
            }

            if ($this->security_awareness) {
                $this->travel->security_awareness = $this->security_awareness;
            }

            if ($this->travel_refusal) {
                $this->travel->travel_refusal = $this->travel_refusal;
            }

            if ($this->approval_date) {
                $this->travel->approval_date = $this->approval_date;
            }

            $this->travel->save();

            if (is_array($this->employee_id) && count($this->employee_id) > 0) {
                $employee_travel = EmployeeTravel::where('travel_id', $this->travel->id)->first();
                foreach ($this->employee_id as $item) {
                    $employee_travel->employee_id = $item;
                    $employee_travel->save();
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            Log::info('Error in editing travel:'.$th);

            return;
        }

        session()->flash('message.success', 'Travel details updated successfully');

        return redirect()->route('travel.list');

    }
}
