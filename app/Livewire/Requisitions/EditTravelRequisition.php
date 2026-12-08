<?php

namespace App\Livewire\Requisitions;

use App\Models\Country;
use App\Models\Donor;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Requisitions\TravelRequisition;
use App\Models\RequisitionTravelList;
use App\Models\Supplier;
use App\Models\Travel;
use App\Services\Shared\FinancialPeriodService;
use Auth;
use Carbon\Carbon;
use DB;
use Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Str;

class EditTravelRequisition extends Component
{
    public ?TravelRequisition $requisition;

    public ?string $destination;

    public ?string $departure_date;

    public ?string $return_date;

    public ?string $departure_time;

    public ?string $return_time;

    public ?string $accomodation;

    public ?string $flight_number;

    public ?string $hotel_name;

    public ?string $hotel_address;

    public ?string $hotel_contact_person;

    public ?string $hotel_phone_number;

    public ?string $hotel_email;

    public ?int $country_id;

    public $travel_lists = [];

    public ?array $travel_fields;

    public $requisition_travel_total;

    public ?bool $per_diem;

    public $amount;

    public ?array $fields;

    public $note;

    public $reference_number;

    public ?int $supplier_id;

    public ?int $travel_id;

    public ?int $travel_duration;

    public ?string $city;

    public ?Collection $donorAccounts;

    public ?int $donor_id;

    public ?Collection $projects;

    public ?Collection $subProjects;

    public ?int $project_id;

    public ?int $sub_project_id;

    public function rules()
    {
        return [
            'departure_date' => ['required', 'date'],
            'return_date' => 'required|date|after:departure_date',
            'hotel_name' => 'required|string',
            'country_id' => 'required|numeric',
            'project_id' => 'required|integer',
            'sub_project_id' => 'nullable|integer',
        ];
    }

    #[Computed]
    public function suppliers(): Collection
    {
        return Supplier::query()->select('id', 'name')->orderBy('name')->get();
    }

    public function donorAccounts()
    {
        return Donor::query()->select('id', 'name')->get();
    }

    public function mount(?int $id = null)
    {
        $this->requisition = $id ? TravelRequisition::findOrFail($id) : new TravelRequisition;
        $this->departure_date = $this->requisition->departure_date ?? null;

        $this->return_date = $this->requisition->return_date ?? null;
        $this->hotel_name = $this->requisition->hotel_name ?? null;
        $this->country_id = $this->requisition->country_id ?? -1;
        $this->requisition_travel_total = $this->requisition->total ?? 0;
        $this->amount = $this->requisition->amount ?? 0;
        $this->note = $this->requisition->note ?? null;
        $this->reference_number = $this->requisition->reference_number ?? null;
        $this->supplier_id = $this->requisition->supplier_id ? $this->requisition->supplier_id : -1;
        $this->travel_id = $this->requisition->travel_id ? $this->requisition->travel_id : -1;
        $this->travel_duration = $this->requisition->travel_duration ? $this->requisition->travel_duration : 0;
        $this->city = $this->requisition->city ? $this->requisition->city : '';
        $this->donorAccounts = $this->donorAccounts();
        $this->donor_id = $this->requisition->donor_id ?? -1;
        $this->project_id = $this->requisition->project_id ?? -1;
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
        $this->sub_project_id = $this->requisition->sub_project_id ?? -1;
        $this->travel_lists = Travel::query()
            ->where('status', 'Approved')
            ->when(! Auth::user()->hasPermissionTo('travel.view') && Gate::check('do-employee-actions'), function (Builder $q) {
                /** @var \App\Models\User $user */
                $user = Auth::user();
                $q->where('user_id', $user->id);
            })
            ->when(! Auth::user()->hasPermissionTo('travel.view') && ! Gate::check('do-employee-actions'), function (Builder $q) {
                // This user does not have permissions to view other's travel docs, and they are not an employee
                $q->where('id', -1);
            })
            ->get();
        $travel_list_new_field = [['id' => null, 'travel_item' => '', 'travel_quantity' => 0, 'cost' => 0, 'uuid' => strval(Str::uuid())]];
        $this->travel_fields =
            count($this->requisition->items) > 0
            ? $this->requisition->items
                ->map(
                    fn (RequisitionTravelList $travelList) => [
                        'id' => $travelList->id,
                        'travel_item' => $travelList->travel_item,
                        'travel_quantity' => $travelList->travel_quantity,
                        'cost' => $travelList->cost,
                        'uuid' => strval(Str::uuid()),
                    ],
                )
                ->toArray()
            : $travel_list_new_field;
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $financialPeriod = app(FinancialPeriodService::class)->isDateInOpenPeriod($this->departure_date);
            if ($financialPeriod) {
                $this->requisition->departure_date = $this->departure_date;
            } else {
                return redirect()->back()->with('message.danger', 'Departure Date does not fall in the open financial period');
            }
            $this->requisition->return_date = $this->return_date;
            $this->requisition->hotel_name = $this->hotel_name;
            $this->requisition->country_id = $this->country_id;
            $this->requisition->user_id = auth()->user()->id;
            $this->requisition->amount = $this->amount;
            $this->requisition->total = $this->requisition_travel_total;
            $this->requisition->note = $this->note;
            $this->requisition->reference_number = $this->reference_number;
            $this->requisition->travel_duration = $this->travel_duration;
            $this->requisition->city = $this->city;
            $this->requisition->travel_id = $this->travel_id;
            $this->requisition->donor_id = $this->donor_id;
            $this->requisition->project_id = $this->project_id;
            $this->requisition->sub_project_id = $this->sub_project_id != -1 ? $this->sub_project_id : null;
            $this->requisition->save();

            // Delete the existing travel items
            $this->requisition->items()->delete();

            // Save the associated travel items
            foreach ($this->travel_fields as $travelField) {
                $this->requisition->items()->create([
                    'travel_item' => $travelField['travel_item'],
                    'travel_quantity' => $travelField['travel_quantity'],
                    'cost' => $travelField['cost'],
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('travel-requisitions.index')->with('message.success', 'Travel Requisition has been saved successfully');
    }

    public function render()
    {
        $countries = Country::query()->get();

        return view('livewire.requisitions.edit-travel-requisition', compact('countries'));
    }

    public function addTravelField(): void
    {
        $this->travel_fields[] = ['id' => null, 'travel_item' => '', 'travel_quantity' => 0, 'cost' => 0, 'uuid' => strval(Str::uuid())];
    }

    public function removeTravelField(int $id): void
    {
        array_splice($this->travel_fields, $id, 1);
        $this->calculate_requisition_travel_totals();

        // $sum = 0;
        // foreach ($this->fields as $field) {
        //     $field['sub_total'] = (int) $field['quantity'] * (int) $field['market_rate'];
        //     $sum += $field['sub_total'];
        // }
        // $this->total = $sum;
    }

    public function updated($property)
    {
        if (preg_match("/^fields\.(\d+)\.[a-zA-Z]+$/", $property, $matches)) {
            $index = $matches[1];
            $this->fields[$index]['quantity'] = empty($this->fields[$index]['quantity']) ? 0 : intval($this->fields[$index]['quantity']);
            $this->fields[$index]['market_rate'] = empty($this->fields[$index]['market_rate']) ? 0 : intval($this->fields[$index]['market_rate']);

            $this->fields[$index]['amount'] = $this->fields[$index]['quantity'] * $this->fields[$index]['market_rate'];
        }

        $this->calculate_requisition_travel_totals();

        if ($property === 'per_diem') {
            if ($this->per_diem) {
                $travel = Travel::query()->findOrFail($this->travel_id);
                $country = Country::query()
                    ->where('name', $travel->country)
                    ->first();
                if (! empty($country && $this->return_date)) {
                    $start = Carbon::parse($this->departure_date);
                    $end = Carbon::parse($this->return_date);
                    $number_of_days = $end->diffInDays($start) + 1;
                    $this->travel_duration = $number_of_days;
                    $this->amount = $number_of_days; // Optionally, reset amount if per diem is checked
                }
            }
        }

        if ($property === 'travel_id') {
            $travel = Travel::query()->findOrFail($this->travel_id);

            $this->departure_date = $travel->travel_date;
            $this->hotel_name = $travel->hotel_name;
            $country = Country::query()
                ->where('name', $travel->country)
                ->first();
            $this->country_id = $country->id;
            $this->note = $travel->travel_purpose;
        }
        $donor = Donor::query()->where('id', $this->donor_id)->first();
        $this->projects = $donor?->projects;
        $project = Project::query()->where('id', $this->project_id)->first();
        $this->subProjects = $project?->subProjects;
    }

    // public function calculate_totals()
    // {
    //     $this->total = $this->requisition_items_total;
    //     // $sum = 0;
    //     // foreach ($this->fields as $field) {
    //     //     $field['sub_total'] = (int) $field['quantity'] * (int) $field['market_rate'];
    //     //     $sum += $field['sub_total'];
    //     // }
    //     // $this->requisition_items_total = $sum;
    // }

    public function calculate_requisition_travel_totals()
    {
        $sum_0 = 0;
        foreach ($this->travel_fields as $travel_field) {
            $sum_0 += (int) $travel_field['cost'] * $travel_field['travel_quantity'];
        }
        $this->requisition_travel_total = $sum_0;
    }
}
