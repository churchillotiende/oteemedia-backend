<?php

namespace App\Livewire\Employees;

use App\Models\Bank;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeBankDetails;
use App\Models\EmployeeDocument;
use App\Models\EmployeeField;
use App\Models\Employees\Settings\Gender;
use App\Models\Employees\Settings\MaritalStatus;
use App\Models\Employees\Settings\PositionLevel;
use App\Models\Employees\Settings\TypeOfEmployeement;
use App\Models\JobDetail;
use App\Models\NextOfKin;
use App\Models\Payroll\SalaryRule;
use App\Models\Salary;
use App\Models\Shared\IdAutoGeneration;
use App\Models\Statutory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class SaveEmployee extends Component
{
    use WithFileUploads;

    public $name;

    public ?string $field_id = '';

    public $surname;

    public $email;

    public $birthDate;

    public $gender_id = -1;

    public $employee_id;

    public $phone;

    public $designation_id = -1;

    public $department_id;

    public $permissions = [];

    public ?array $fields;

    public $basic_salary;

    public $bank;

    public $branch;

    public $amount;

    public $account_number;

    public $account_type;

    public $mode_of_payment;

    public ?bool $deduct_nhif = null;

    public ?bool $deduct_payee = null;

    public ?bool $deduct_nssf = null;

    public ?bool $allow_personal_relief = null;

    public $nhif_amount;

    public $nssf_amount;

    public ?array $sections;

    public ?Employee $employee;

    public $type_of_employment_id = -1;

    public $job_title;

    public $position_level_id = -1;

    public $start_date;

    public $end_date;

    public $contract_details;

    public $bank_name = -1;

    public $account_name;

    public $bank_branch = -1;

    public $next_of_kin_name;

    public $next_of_kin_contact;

    public $next_of_kin_relationship;

    public $kra_pin;

    public $nssf_number;

    public $nhif_number;

    public $front_id;

    public $back_of_id;

    public $cv;

    public $kcse_certificate;

    public $kcpe_certificate;

    public $other;

    public $national_id;

    public $marital_status_id = -1;

    public $company_branch;

    public $net_pay;

    public $bank_branches;

    public $file_number;

    public $file_path_value;

    public $file_name;

    public ?bool $deactivated = null;

    public ?bool $is_taxable;

    public $emp_id;

    public $existingFieldTitles = [];

    public $selectedFieldIndex = null;

    public $cards = [['title' => 'Income', 'fields' => []], ['title' => 'Deductions', 'fields' => []]];

    public ?string $frontIdPath;

    public ?string $backOfIdPath;

    public ?string $cvPath;

    public ?string $kcseCertificatePath;

    public ?string $kcpeCertificatePath;

    public ?string $otherPath;

    public $auto;

    public $voluntary_nssf;

    public $pension;

    public $housing_levy;

    public $type_of_empoyment;

    public $designations = [];

    public $supervisor_id = -1;

    public $type;

    public $supervisors = [];

    public $amount_type;

    public $deducts_or_adds_from;

    public $fieldsData;

    public $selectFields = [];

    public ?array $field_ids;

    public ?string $current_path;

    public $media_path;

    public int $max_size = 1024 * 256; // 256mb

    public $document;

    public $statutory;

    public $avatar;

    public $photo;

    public $tempAvatarUrl;

    public $user;

    public function mount(?int $id = null): void
    {
        $this->employee = $id ? Employee::with('salary', 'jobDetail', 'bankDetails', 'document')->findOrFail($id) : new Employee;

        $this->user = User::query()->where('employee_id', $id)->first();

        $this->photo = $this->employee->avatar ? Storage::url($this->employee->avatar) : null;
        // dd($this->tempAvatarUrl);

        $new_field = ['id' => null, 'name' => '', 'amount_type' => '', 'type' => '', 'deducts_or_adds_from', 'is_taxable' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];

        $this->supervisors = Employee::query()->get();

        // $this->fieldsData = EmployeeField::query()
        //     // ->select('name', DB::raw('MAX(type) as type'), DB::raw('MAX(amount_type) as amount_type'), DB::raw('MAX(amount) as amount'))
        //     ->when(
        //         !empty($this->field_id),
        //         fn (Builder $q) => $q->where('id', $this->field_id)
        //     )
        //     ->get();

        $this->fieldsData = SalaryRule::query()
            ->when(! empty($this->field_id), fn (Builder $q) => $q->where('field_id', $this->field_id))
            ->get();

        $this->fields =
            count($this->employee->fields) > 0
                ? $this->employee->fields
                    ->map(function (EmployeeField $field) {
                        return [
                            'id' => $field->id,
                            'name' => $field->name,
                            'type' => $field->type,
                            'amount_type' => $field->amount_type,
                            'amount' => $field->amount, // Initialize fields key
                            'is_taxable' => (bool) $field->is_taxable,
                        ];
                    })
                    ->toArray()
                : [$new_field];

        $this->selectFields =
            count($this->fieldsData) > 0
                ? $this->fieldsData->map(function ($field) {
                    return [
                        'name' => $field['name'],
                        'type' => $field['type'],
                        'amount_type' => $field['amount_type'],
                        'deducts_from' => $field['deducts_from'],
                        'cap_limit' => $field['cap_limit'] ?? 0,
                        'employer_amount' => $field['employer_amount'] ?? 0,
                        'amount' => $field['amount'],
                    ];
                })
                : $new_field;

        $this->name = $this->employee->name;
        $this->surname = $this->employee->surname;
        $this->email = $this->employee->email;
        $this->birthDate = $this->employee->birthDate;
        $this->document = $this->employee->document; // Assuming $this->employee is available

        // Assign file paths to properties
        $this->frontIdPath = $this->front_id = $this->document?->front_id_path ?? '';
        $this->backOfIdPath = $this->back_of_id = $this->document?->back_of_id_path ?? '';
        $this->cvPath = $this->cv = $this->document?->cv_path ?? '';
        $this->kcseCertificatePath = $this->kcse_certificate = $this->document?->kcse_certificate_path ?? '';
        $this->kcpeCertificatePath = $this->kcpe_certificate = $this->document?->kcpe_certificate_path ?? '';
        $this->otherPath = $this->other = $this->document?->other_path ?? '';

        $this->back_of_id = $this->document?->back_of_id;
        $this->cv = $this->document?->cv;
        $this->kcse_certificate = $this->document?->kcse_certficate;
        $this->kcpe_certificate = $this->document?->kcpe_certficate;
        $this->other = $this->document?->other;

        $nextOfKin = $this->employee->nextofkin;
        $this->current_path = $this->media_path = $nextOfKin->file_path_value ?? '';
        $this->next_of_kin_name = $nextOfKin?->name;
        $this->next_of_kin_contact = $nextOfKin?->phone_number;
        $this->next_of_kin_relationship = $nextOfKin?->relationship;
        $this->file_number = $nextOfKin?->file_number;

        $this->deduct_nhif = (bool) $this->employee->salary?->deduct_nhif;
        $this->deduct_nssf = (bool) $this->employee->salary?->deduct_nssf;
        $this->deduct_payee = (bool) $this->employee->salary?->deduct_payee;
        $this->allow_personal_relief = (bool) $this->employee->salary?->allow_personal_relief;
        $this->deactivated = (bool) $this->employee->deactivated_at;
        $this->emp_id = $this->employee->emp_id;
        $this->phone = $this->employee->phone;
        $this->national_id = $this->employee->national_id;
        $this->start_date = $this->employee->jobDetail?->start_date;
        $this->end_date = $this->employee->jobDetail?->end_date;
        $this->contract_details = $this->employee->jobDetail?->contract_details;
        $this->basic_salary = $this->employee->salary?->basic_salary;
        $this->bank_name = $this->employee->bankDetails?->bank_name ?? -1;
        $this->bank_branch = $this->employee->bankDetails?->branch_name ?? -1;
        $this->account_name = $this->employee->bankDetails?->account_name;

        if ($this->bank_name) {
            $this->loadBankBranches();
        }

        // Mounting Statutories

        $this->statutory = $this->employee->statutory;
        $this->kra_pin = $this->employee->statutory?->kra_pin;
        $this->nssf_number = $this->employee->statutory?->nssf_number;
        $this->nhif_number = $this->employee->statutory?->nhif_number;

        // Foreign key relationships

        $this->marital_status_id = $this->employee->marital_status_id ?? -1;
        $this->gender_id = $this->employee->gender_id ?? -1;
        $this->department_id = $this->employee->department_id ?? -1;
        $this->designation_id = $this->employee->designation_id ?? -1;
        $this->position_level_id = $this->employee->jobDetail?->position_level_id ?? -1;
        $this->type_of_employment_id = $this->employee->jobDetail?->type_of_employment_id ?? -1;
        $this->supervisor_id = $this->employee->jobDetail?->supervisor_id ?? -1;
    }

    public function updatedAvatar()
    {
        if ($this->avatar) {
            $this->tempAvatarUrl = $this->avatar->temporaryUrl();
        }
    }

    public function addField()
    {
        $this->fields[] = ['id' => null, 'name' => '', 'amount_type' => '', 'type' => '', 'deducts_or_adds_from' => '', 'amount' => '', 'uuid' => strval(\Str::uuid())];
    }

    // public function add_select_field()
    // {
    //     $newField = [
    //         'name' => null,
    //         'type' => null,
    //         'amount_type' => null,
    //         'deducts_or_adds_from' => null,
    //         'amount' => null,
    //     ];

    //     $this->selectFields[] = $newField;
    // }

    public function add_select_field()
    {
        $this->field_ids[] = null; // Add a new item to the field_ids array
    }

    public function remove_select_field($index)
    {
        unset($this->field_ids[$index]); // Remove the select field at the specified index
    }

    public function removeSelectField($index)
    {
        unset($this->selectFields[$index]);
        $this->selectFields = array_values($this->selectFields);
    }

    public function designationTest()
    {
        dd($this->designation_id);
    }

    public function addNewField($cardIndex)
    {
        // $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
        $existingFields = $this->cards[$cardIndex]['fields'];

        // Create a new field with empty title and value
        $newField = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];

        // Add the new field to the existing fields
        array_push($existingFields, $newField);

        // Update the fields for the card
        $this->cards[$cardIndex]['fields'] = $existingFields;

        // Fetch the relevant field titles from the database based on the card type
        $type = $this->cards[$cardIndex]['title'];
        $existingFieldTitles = EmployeeField::where('type', $type)->groupBy('title')->pluck('title')->toArray();

        // Update the existingFieldTitles for the card
        $this->cards[$cardIndex]['existingFieldTitles'] = $existingFieldTitles;
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }

    public function addIncomeField($cardIndex, $existingTitles)
    {
        // Add existing field titles to the specified card's fields array
        foreach ($existingTitles as $title) {
            $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => $title, 'value' => '', 'type' => ''];
        }
    }

    public function addDeductionsField($cardIndex, $existingTitles)
    {
        // Add existing field titles to the specified card's fields array
        foreach ($existingTitles as $title) {
            $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => $title, 'value' => '', 'type' => ''];
        }
    }

    public function removeIncomeField($cardIndex, $fieldIndex)
    {
        unset($this->cards[$cardIndex]['fields'][$fieldIndex]);
        $this->cards[$cardIndex]['fields'] = array_values($this->cards[$cardIndex]['fields']);
    }

    public function removeDeductionsField($cardIndex, $fieldIndex)
    {
        unset($this->cards[$cardIndex]['fields'][$fieldIndex]);
        $this->cards[$cardIndex]['fields'] = array_values($this->cards[$cardIndex]['fields']);
    }

    public function addSelectField($cardIndex)
    {
        $cardTitle = $this->cards[$cardIndex]['title'];
        $this->existingFieldTitles = EmployeeField::query()->where('type', $cardTitle)->groupBy('title')->pluck('title')->toArray();
        $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
    }

    public function rules(): array
    {
        $max_size = 1024 * 256; // 256mb

        return [
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'gender_id' => 'required|max:255|integer|exists:genders,id',
            'national_id' => 'required|string',
            'department_id' => 'required|integer|exists:departments,id',
            'designation_id' => 'required|integer',
            'supervisor_id' => 'nullable|integer',
            'marital_status_id' => 'nullable|integer',
            'phone' => 'required|numeric',
            'company_branch' => 'string|nullable',
            'email' => ['required', 'email', Rule::unique('employees')->ignore($this->employee->id), $this->user?->id ? Rule::unique('users')->ignore($this->user->id) : Rule::unique('users')],
            'fields.*.name' => 'required|string',
            'fields.*.type' => 'required|string',
            'fields.*.amount' => 'required|numeric',
            'fields.*.is_taxable' => 'nullable|boolean',

            'type_of_employment_id' => 'nullable|integer',
            'position_level_id' => 'integer|nullable',
            'start_date' => 'string|nullable',
            'contract_details' => 'string|nullable',
            'birthDate' => 'date|required',

            // 'cards' => 'required|array',
            // 'cards.*.fields' => 'required|array',
            // 'cards.*.fields.*.title' => 'required|string',
            // 'cards.*.fields.*.value' => 'required|numeric',

            'basic_salary' => 'required|numeric',
            // 'bank_name' => 'nullable|string',
            // 'bank_branch' => 'nullable|string',
            'account_name' => 'nullable|string',
            'account_number' => 'nullable|string',
            'media_path' => "nullable|max:{$max_size}",
            'front_id' => "nullable|max:{$max_size}",
            'back_of_id' => "nullable|max:{$max_size}",
            'cv' => "nullable|max:{$max_size}",
            'kcpe_certificate' => "nullable|max:{$max_size}",
            'kcse_certificate' => "nullable|max:{$max_size}",
            'other' => "nullable|max:{$max_size}",
            'is_taxable' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'cards.*.fields.required' => 'This section needs atleast one field',
            'cards.*.fields.*.title.required' => 'The field title is required',
            'cards.*.fields.*.value.required' => 'The field value is required',
            'cards.*.fields.*.value.*' => 'The entered value is invalid',
        ];
    }

    public function loadBankBranches()
    {
        $bank = Bank::where('name', $this->bank_name)->first();

        if ($bank) {
            // Populate the branch dropdown with bankBranches
            $this->bank_branches = $bank->bankBranches;

            // If the current bank branch is not in the list, reset it
            if (! in_array($this->bank_branch, $this->bank_branches->pluck('branch_name')->toArray())) {
                $this->bank_branch = -1;
            }
        } else {
            // Clear the branch dropdown if no bank is selected
            $this->bank_branches = [];
            $this->bank_branch = -1;
        }
    }

    public function updated($propertyName)
    {
        if ($propertyName === 'bank_name') {
            $this->loadBankBranches();
        }

        // if ($propertyName === 'type_of_employment_id') {
        //     // Check if the type of employment is "Permanent"
        //     if ($this->type_of_employment_id === 'Permanent') {
        //         // Reset the end_date property and hide the End Date field
        //         $this->reset('end_date');
        //     } else {
        //     }
        // }

        if ($propertyName === 'department_id') {
            $department = Department::where('id', $this->department_id)->first();

            if ($department) {
                $this->designations = $department->designations;
            } else {
                $this->designations = [];
            }
        }
    }

    public function loadFields()
    {
        $this->cards = [];

        $employeeFields = EmployeeField::where('employee_id', $this->employee->id)->get();

        foreach ($employeeFields->groupBy('type') as $type => $fields) {
            $card['title'] = $type;
            $card['fields'] = [];

            foreach ($fields as $field) {
                $card['fields'][] = [
                    'id' => $field->id,
                    'title' => $field->title,
                    'value' => $field->description, // Assuming your 'value' is stored in the 'description' column
                ];
            }

            $this->cards[] = $card;
        }
    }

    public function getCardFields(): array
    {
        // Fetch all card fields from the database
        $fields = EmployeeField::all();

        // Group the fields by card title
        $groupedFields = $fields->groupBy('type');

        // Initialize cards with the initial structure
        $cards = [['title' => 'Income', 'fields' => []], ['title' => 'Deductions', 'fields' => []]];

        // Map the grouped fields to the format expected in the Blade template
        foreach ($groupedFields as $type => $fields) {
            $index = $type === 'Income' ? 0 : 1;
            $cards[$index]['fields'] = array_merge(
                $cards[$index]['fields'],
                $fields
                    ->map(function ($field) {
                        return [
                            'id' => $field->id,
                            'title' => $field->title,
                            'value' => $field->description,
                            'type' => $field->type,
                        ];
                    })
                    ->toArray(),
            );
        }

        return $cards;
    }

    public function render()
    {
        $users = DB::table('employees');
        $departments = DB::table('departments')->get();
        $this->designations = Designation::query()
            ->where('department_id', $this->department_id)
            ->get();
        $designations = $this->designations;
        $banks = Bank::query()->get();
        $genders = Gender::query()->orderBy('name', 'asc')->get();
        $maritalStatuses = MaritalStatus::query()->orderBy('name', 'asc')->get();
        $positionLevels = PositionLevel::query()->orderBy('name', 'asc')->get();
        $typeOfEmployments = TypeOfEmployeement::query()->orderBy('name', 'asc')->get();

        return view('livewire.employees.save-employee', compact('users', 'departments', 'designations', 'banks', 'genders', 'maritalStatuses', 'positionLevels', 'typeOfEmployments'));
    }

    public function updatedEmpId($value)
    {
        $this->auto = IdAutoGeneration::query()->first();

        if ($this->auto?->deactivated && $this->employee->emp_id !== null) {
            $this->emp_id = $this->emp_id;
        } else {
            $numericValue = preg_replace('/[^0-9]/', '', $value);

            // Ensure the numeric value is within the range of 0 to 999
            $numericValue = max(0, min(999, intval($numericValue)));

            // Convert the numeric value to a string before padding
            $numericValueString = strval($numericValue);

            // Format the numeric value with leading zeros to make it three digits
            $formattedValue = str_pad($numericValueString, intval($this->auto->digit), '0', STR_PAD_LEFT);

            // Update the employee_id property with the formatted value prefixed with 'EMP'
            $this->emp_id = $this->auto->prefix.$formattedValue;
        }
    }

    private function generateEmpId($auto)
    {
        // Convert start_from value to integer
        $startFrom = intval($auto->start_from);

        $last_id = Employee::max('emp_id');

        $new_id = intval(substr($last_id, 3));

        $new_id = $new_id ?: $startFrom - 1;

        $new_id = $new_id + 1;

        $formattedValue = str_pad(strval($new_id), intval($auto->digit), '0', STR_PAD_LEFT);

        // Combine prefix and formatted value
        return $auto->prefix.$formattedValue;
    }

    // public function saveSelectFields()
    // {

    //     foreach ($this->selectFields as $field) {
    //         // Insert new field with employee_id and user-entered amount
    //         EmployeeField::create([
    //             'employee_id' => $this->employee->id, // Assuming $this->employee is available
    //             'name' => $field['name'],
    //             'type' => $field['type'],
    //             'amount_type' => $field['amount_type'],
    //             'deducts_or_adds_from' => $field['deducts_or_adds_from'],
    //             'amount' => $field['amount'], // Use user-entered amount
    //         ]);
    //     }
    // }

    public function saveSelectFields()
    {
        foreach ($this->field_ids as $field_id) {
            // Fetch the EmployeeField model based on the ID
            $employeeField = EmployeeField::query()->findOrFail($field_id);

            $employee_field = new EmployeeField;

            // Update the existing field with employee_id and other necessary fields

            $employee_field->employee_id = $employeeField->employee_id;
            $employee_field->name = $employeeField->name;
            $employee_field->type = $employeeField->type;
            $employee_field->amount_type = $employeeField->amount_type;
            $employee_field->amount = $employeeField->amount;

            $employee_field->save();
        }
    }

    public function saveEmployeeFields(): void
    {
        try {
            foreach ($this->field_ids as $field_id) {
                // Skip if the field_id is null
                if ($field_id === null) {
                    continue;
                }

                // Fetch the EmployeeField model based on the ID
                $salaryRule = SalaryRule::findOrFail($field_id);

                // Log to check values
                \Log::info('Employee ID: '.$this->employee->id);
                \Log::info('EmployeeField Name: '.$salaryRule->name);

                // Check if an EmployeeField with this salary_rule_id already exists for the employee
                EmployeeField::query()
                    ->where('salary_rule_id', $salaryRule->id)
                    ->where('employee_id', $this->employee->id)
                    ->whereNotIn('id', $this->field_ids) // Ensures only outdated fields are deleted
                    ->delete();

                // Create a new EmployeeField instance and assign values
                $employee_field = new EmployeeField;

                $employee_field->employee_id = $this->employee->id;
                $employee_field->name = $salaryRule->name;
                $employee_field->type = $salaryRule->type;
                $employee_field->amount_type = $salaryRule->amount_type;
                $employee_field->amount = $salaryRule->amount;
                $employee_field->deleted_at = $salaryRule->deleted_at ?? null;
                $employee_field->is_taxable = $salaryRule->is_taxable;
                $employee_field->salary_rule_id = $salaryRule->id;

                // Save the new EmployeeField instance
                $employee_field->save();
            }

            // Update existing fields
            foreach ($this->fields as $field) {
                if (! empty($field['id'])) {
                    // Update existing field
                    $existingField = EmployeeField::find($field['id']);
                    if ($existingField) {
                        $existingField->update([
                            'name' => $field['name'],
                            'amount_type' => $field['amount_type'],
                            'amount' => $field['amount'],
                            'type' => $field['type'],
                            'deducts_from' => $field['deducts_from'] ?? 'Basic',
                            'cap_limit' => $field['cap_limit'] ?? 0,
                            'employer_amount' => $field['employer_amount'] ?? 0,
                        ]);
                    }
                } else {
                    // Insert new field
                    EmployeeField::create([
                        'employee_id' => $this->employee->id,
                        'name' => $field['name'],
                        'amount_type' => $field['amount_type'],
                        'amount' => $field['amount'],
                        'type' => $field['type'],
                        'deducts_from' => $field['deducts_from'] ?? 'Basic',
                        'cap_limit' => $field['cap_limit'] ?? 0,
                        'employer_amount' => $field['employer_amount'] ?? 0,
                    ]);
                }
            }
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $exception) {
            // Handle the 404 error gracefully
            // You can log the error, notify the user, or take any other appropriate action
            // For example:
            \Log::error('EmployeeField not found with ID: ');
            // You may also consider showing a user-friendly error message
            // $this->addError('field_id', 'EmployeeField not found with ID: ' . $field_id);
        }
    }

    public function store()
    {
        $this->validate();

        try {
            \DB::beginTransaction();

            if (! $this->employee->emp_id) {
                $auto = IdAutoGeneration::query()->first();

                // Generate emp_id based on auto-generation settings or user input
                $emp_id = $auto && ! $auto->deactivated ? $this->generateEmpId($auto) : $this->emp_id;
                if ($emp_id === null) {
                    $emp_id = ''; // Or any other default value you prefer
                }

                $this->employee->emp_id = $emp_id;
            }
            // $this->employee = new Employee();
            $this->employee->name = $this->name;
            $this->employee->email = $this->email;
            $this->employee->birthDate = $this->birthDate;
            $this->employee->gender_id = isset($this->gender_id) && $this->gender_id >= 0 ? $this->gender_id : null;
            $this->employee->department_id = isset($this->department_id) && $this->department_id >= 0 ? $this->department_id : null;
            $this->employee->designation_id = isset($this->designation_id) && $this->designation_id >= 0 ? $this->designation_id : null;
            $this->employee->marital_status_id = isset($this->marital_status_id) && $this->marital_status_id >= 0 ? $this->marital_status_id : null;
            $this->employee->company = 'OteeLabs';
            $this->employee->surname = $this->surname;
            $this->employee->phone = $this->phone;
            $this->employee->national_id = $this->national_id;
            $this->employee->deactivated_at = $this->deactivated ? $this->employee->deactivated_at ?? now() : null;
            $this->employee->avatar = $this->avatar?->store('public/profile') ?? '';
            $this->employee->save();

            if ($this->employee->salary) {
                $this->employee->salary()->delete();
            }

            $salary = new Salary;
            $salary->basic_salary = $this->basic_salary;
            $salary->deduct_nhif = $this->deduct_nhif ? now() : null;
            $salary->deduct_payee = $this->deduct_payee ? now() : null;
            $salary->deduct_nssf = $this->deduct_nssf ? now() : null;
            $salary->allow_personal_relief = $this->allow_personal_relief ? now() : null;
            $salary->created_by = 'Oteemdia';
            $salary->housing_levy = $this->housing_levy; // Correct assignment
            $salary->voluntary_nssf = $this->voluntary_nssf;
            $salary->pension = $this->pension;
            $salary->employee_id = $this->employee->id;

            $salary->save();

            $added_fields = [];

            $this->employee->load('jobDetail');

            if ($this->employee->jobDetail) {
                $this->employee->jobDetail()->delete();
            }
            $jobDetail = new JobDetail;

            $jobDetail->type_of_employment_id = isset($this->type_of_employment_id) && $this->type_of_employment_id >= 0 ? $this->type_of_employment_id : null;
            $jobDetail->supervisor_id = isset($this->supervisor_id) && $this->supervisor_id >= 0 ? $this->supervisor_id : null;
            $jobDetail->position_level_id = isset($this->position_level_id) && $this->position_level_id >= 0 ? $this->position_level_id : null;
            $jobDetail->start_date = $this->start_date;
            $jobDetail->end_date = $this->end_date;
            $jobDetail->contract_details = $this->contract_details;
            $jobDetail->employee_id = $this->employee->id;

            $jobDetail->updated_at = date('Y-m-d H:i:s'); // Correct timestamp format
            $jobDetail->created_at = date('Y-m-d H:i:s'); // Correct timestamp format

            $jobDetail->save();

            $this->employee->load('bankDetails');

            if ($this->employee->bankDetails) {
                $this->employee->bankDetails()->delete();
            }
            $bankDetails = new EmployeeBankDetails;

            $bankDetails->bank_name = $this->bank_name;
            $bankDetails->account_name = $this->account_name;
            $bankDetails->account_number = $this->account_number;
            $bankDetails->branch_name = $this->bank_branch;
            $bankDetails->employee_id = $this->employee->id;

            $bankDetails->save();

            $customPath = 'public/employees/next-of-kin/documents';

            $this->employee->load('nextofkin');

            $this->employee->load('nextofkin');

            if ($this->employee->nextofkin) {
                $nextOfKin = $this->employee->nextofkin()->delete();
            }
            $nextOfKin = new NextOfKin;

            $nextOfKin->name = $this->next_of_kin_name;
            $nextOfKin->phone_number = $this->next_of_kin_contact;
            $nextOfKin->relationship = $this->next_of_kin_relationship;
            $nextOfKin->file_number = $this->file_number;
            $nextOfKin->employee_id = $this->employee->id;

            if (gettype($this->media_path) != 'string') {
                $nextOfKin->file_path_value = $this->media_path?->store($customPath);
            }
            $nextOfKin->file_path_value = $nextOfKin->file_path_value ?? $this->media_path;
            $nextOfKin->file_name = $this->file_name;

            $nextOfKin->save();
            $this->employee->load('statutory');

            if ($this->employee->statutory) {
                $this->employee->statutory()->delete();
            }
            $statutory = new Statutory;

            $statutory->kra_pin = $this->kra_pin;
            $statutory->nssf_number = $this->nssf_number;
            $statutory->nhif_number = $this->nhif_number;
            $statutory->employee_id = $this->employee->id;
            $statutory->save();

            $customPath = 'public/employees/documents';

            // Save the file paths to the database
            $this->employee->load('document');

            if ($this->employee->document) {
                $this->employee->document()->delete();
            }
            $this->document = new EmployeeDocument;

            if (gettype($this->front_id) != 'string') {
                $this->frontIdPath = $this->front_id?->store($customPath);
            }

            if (gettype($this->back_of_id) != 'string') {
                $this->backOfIdPath = $this->back_of_id?->store($customPath);
            }

            if (gettype($this->cv) != 'string') {
                $this->cvPath = $this->cv?->store($customPath);
            }

            if (gettype($this->kcpe_certificate) != 'string') {
                $this->kcpeCertificatePath = $this->kcpe_certificate?->store($customPath);
            }

            if (gettype($this->kcse_certificate) != 'string') {
                $this->kcseCertificatePath = $this->kcse_certificate?->store($customPath);
            }

            if (gettype($this->other) != 'string') {
                $this->otherPath = $this->other?->store($customPath);
            }

            $this->document->front_id_path = $this->document->front_id_path ?? $this->frontIdPath;
            $this->document->back_of_id_path = $this->document->back_of_id_path ?? $this->backOfIdPath;
            $this->document->cv_path = $this->document->cv_path ?? $this->cvPath;
            $this->document->kcse_certificate_path = $this->document->kcse_certificate_path ?? $this->kcseCertificatePath;
            $this->document->kcpe_certificate_path = $this->document->kcpe_certificate_path ?? $this->kcpeCertificatePath;
            $this->document->other_path = $this->document->other_path ?? $this->otherPath;
            $this->document->employee_id = $this->employee->id;

            $this->document->save();

            $this->saveEmployeeFields();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollback();
            Log::error('Exception: '.$e->getMessage().' | Trace: '.$e->getTraceAsString());
            throw new \Exception('Record submission failed. Please try again.');
        }

        return redirect(route('employees.view-employees'))->with('message.success', 'Employee Added Successfully');
    }

    public function addSection(): void
    {
        $this->sections[] = [
            'id' => null,
            'title' => '',
            'uuid' => strval(\Str::uuid()),
            'fields' => [],
        ];
    }

    public function removeSection(int $section_idx): void
    {
        array_splice($this->sections, $section_idx, 1);
    }

    // public function addField($cardIndex)
    // {
    //     $cardTitle = $this->cards[$cardIndex]['title'];

    //     $this->existingFieldTitles = EmployeeField::where('type', $cardTitle)->pluck('title')->toArray();

    //     // Add a new field to the appropriate card based on the card title
    //     if ($cardTitle === 'Income') {
    //         $this->addIncomeField($cardIndex, $this->existingFieldTitles);
    //     } elseif ($cardTitle === 'Deductions') {
    //         $this->addDeductionsField($cardIndex, $this->existingFieldTitles);
    //     }
    // }

    // // public function removeField(int $section_idx, int $id): void
    // // {
    // //     array_splice($this->sections[$section_idx]['fields'], $id, 1);
    // // }
    // public function addIncomeField($cardIndex, $existingTitles)
    // {

    //     // Add existing field titles to the card fields array
    //     if ($existingTitles) {
    //         foreach ($existingTitles as $title) {
    //             $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => $title, 'value' => '', 'type' => ''];
    //         }
    //     } else {
    //         $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
    //     }
    // }

    // public function removeIncomeField($cardIndex, $fieldIndex)
    // {
    //     unset($this->cards[$cardIndex]['fields'][$fieldIndex]);
    //     $this->cards[$cardIndex]['fields'] = array_values($this->cards[$cardIndex]['fields']);
    // }

    // public function addDeductionsField($cardIndex, $existingTitles)
    // {
    //     // Add existing field titles to the card fields array
    //     foreach ($existingTitles as $title) {
    //         $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => $title, 'value' => '', 'type' => ''];
    //     }

    //     $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
    // }

    // public function removeDeductionsField($cardIndex, $fieldIndex)
    // {
    //     unset($this->cards[$cardIndex]['fields'][$fieldIndex]);
    //     $this->cards[$cardIndex]['fields'] = array_values($this->cards[$cardIndex]['fields']);
    // }
    // public function addField($cardIndex)
    // {
    //     $cardTitle = $this->cards[$cardIndex]['title'];
    //     $this->existingFieldTitles = EmployeeField::where('type', $cardTitle)->pluck('title')->toArray();

    //     // Add a new field to the appropriate card based on the card title
    //     if ($cardTitle === 'Income') {
    //         $this->addIncomeField($cardIndex, $this->existingFieldTitles);
    //     } elseif ($cardTitle === 'Deductions') {
    //         $this->addDeductionsField($cardIndex, $this->existingFieldTitles);
    //     }
    // }
}
