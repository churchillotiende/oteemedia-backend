<?php

namespace App\Livewire\Employees;

use App\Models\Bank;
use App\Models\Employee;
use App\Models\EmployeeField;
use App\Models\Employees\Settings\Gender;
use App\Models\Employees\Settings\MaritalStatus;
use App\Models\Employees\Settings\PositionLevel;
use App\Models\Employees\Settings\TypeOfEmployeement;
use App\Models\Shared\IdAutoGeneration;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditEmployee extends Component
{
    use WithFileUploads;

    public $name;

    public $surname;

    public $email;

    public $birthDate;

    public $gender = -1;

    public $emp_id;

    public $phone;

    public $designation = -1;

    public $department = -1;

    public $permissions = [];

    public $fields = [];

    public $basic_salary;

    public $bank = -1;

    public $branch = -1;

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

    public $type_of_employeement = -1;

    public $job_title;

    public $position_level;

    public $start_date;

    public $end_date;

    public $contract_details;

    public $bank_name = -1;

    public $account_name;

    public $bank_branch = -1;

    public $next_of_kin_name;

    public $next_of_kin_contact;

    public $next_of_kin_relationship = -1;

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

    public $marital_status = -1;

    public $company_branch;

    public $net_pay;

    public $bank_branches;

    public $file_number;

    public $file_path_value;

    public $file_name;

    public ?bool $deactivated = null;

    public $auto;

    public $cards = [
        ['title' => 'Income', 'fields' => []],
        ['title' => 'Deductions', 'fields' => []],
    ];

    public $frontIdPath = 0;

    public $backOfIdPath = 0;

    public $cvPath = 0;

    public $kcseCertificatePath = 0;

    public $kcpeCertificatePath = 0;

    public $otherPath = 0;

    public $front_id_path;

    public $back_of_id_path;

    public $cv_path;

    public $kcse_certificate_path;

    public $kcpe_certificate_path;

    public $other_path;

    public $defaultFileName;

    public $existingFieldTitles = [];

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'gender' => 'string|max:255|nullable',
            'employee_id' => 'required|string|max:255',
            'national_id' => 'required|numeric',
            'department' => 'required|string',
            'marital_status' => 'string|nullable',
            'designation' => 'required|string',
            'phone' => 'required|numeric',
            'company_branch' => 'string|nullable',
            'email' => 'required|string',

            'type_of_employeement' => 'string|required',
            'position_level' => 'string|nullable  ',
            'start_date' => 'string|nullable',
            'contract_details' => 'string|nullable',

            'cards' => 'required|array',
            'cards.*.fields' => 'required|array',
            'cards.*.fields.*.title' => 'required|string',
            'cards.*.fields.*.value' => 'required|',

            'basic_salary' => 'required|numeric',
            // 'bank_name' => 'string|nullable',
            'account_name' => 'string|nullable',
            'account_number' => 'string|nullable',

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

    public function mount($id)
    {
        $this->employee = Employee::with(['jobDetail', 'bankDetails', 'nextofkin', 'statutory', 'document'])->findorfail($id);
        $this->name = $this->employee->name;
        $this->surname = $this->employee->surname;
        $this->email = $this->employee->email;
        $this->birthDate = $this->employee->birthDate;
        $this->gender = $this->employee->gender;
        $this->emp_id = $this->employee->emp_id;
        $this->phone = $this->employee->phone;
        $this->designation = $this->employee->designation;
        $this->department = $this->employee->department;
        $this->national_id = $this->employee->national_id;
        $this->start_date = $this->employee->jobDetail->start_date;
        $this->end_date = $this->employee->jobDetail->end_date;
        $this->contract_details = $this->employee->jobDetail->contract_details;
        $this->basic_salary = $this->employee->salary->basic_salary;
        $this->bank_name = $this->employee->bankDetails->bank_name;
        $this->account_name = $this->employee->bankDetails->account_name;
        $this->loadFields();
        $document = $this->employee->document; // Assuming $this->employee is available

        // Assign file paths to properties
        $this->front_id = $document?->front_id;
        $this->back_of_id = $document?->back_of_id;
        $this->cv = $document?->cv;
        $this->kcse_certificate = $document?->kcse_certficate;
        $this->kcpe_certificate = $document?->kcpe_certficate;
        $this->other = $document?->other;
        $this->front_id_path = $document?->front_id_path;
        $this->back_of_id_path = $document?->back_of_id_path;
        $this->cv_path = $document?->cv_path;
        $this->kcse_certificate_path = $document?->kcse_certificate_path;
        $this->kcpe_certificate_path = $document?->kcpe_certificate_path;
        $this->other_path = $document?->other_path;
        $this->deduct_nhif = (bool) $this->employee->salary->deduct_nhif;
        $this->deduct_nssf = (bool) $this->employee->salary->deduct_nssf;
        $this->deduct_payee = (bool) $this->employee->salary->deduct_payee;
        $this->allow_personal_relief = (bool) $this->employee->salary->allow_personal_relief;
        $this->deactivated = (bool) $this->employee->deactivated_at;
        // $this->account_number = $this->employee->bankDetails->account_number;
        // $this->bank_branch = $this->employee->bankDetails->branch_name;
        // $this->next_of_kin_name = $this->employee->nextofkin->name;
        // $this->next_of_kin_contact = $this->employee->nextofkin->phone_number;
        // $this->next_of_kin_relationship = $this->employee->nextofkin->relationship;
        // $this->kra_pin = $this->employee->statutory->kra_pin;
        // $this->nssf_number = $this->employee->statutory->nssf_number;
        // $this->nhif_number = $this->employee->statutory->nhif_number;
        // $this->front_id = $this->employee->statutory->front_id;
        // $this->back_of_id = $this->employee->statutory->back_of_id;
        // $this->cv = $this->employee->statutory->cv;
        // $this->kcse_certficate = $this->employee->statutory->kcse_certficate;
        // $this->kcpe_certficate = $this->employee->statutory->kcpe_certficate;
        // $this->other = $this->employee->statutory->other;
        // $this->marital_status = $this->employee->statutory->marital_status;
        // $this->company_branch = $this->employee->statutory->company_branch;
        // $this->national_id = $this->employee->national_id;
        // $this->position_level = $this->employee->statutory->position_level;
        // $this->type_of_employeement = $this->employee->statutory->type_of_employeement;

    }

    public function loadFields()
    {
        $this->cards = [];

        $employeeFields = EmployeeField::where('employee_id', $this->employee->id)->get();

        $existingFieldTitles = $employeeFields->pluck('title');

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
            foreach ($this->cards as $index => $card) {
                $this->cards[$index]['existingFieldTitles'] = EmployeeField::where('type', $card['title'])->pluck('title')->toArray();
            }
        }
        $this->existingFieldTitles = $existingFieldTitles->toArray();
    }

    public function updateFields()
    {
        foreach ($this->cards as $card) {
            foreach ($card['fields'] as $field) {
                $employeeField = isset($field['id'])
                    ? EmployeeField::find($field['id'])
                    : new EmployeeField;

                $employeeField->title = $field['title'];
                $employeeField->description = $field['value'];
                $employeeField->type = $card['title'];
                $employeeField->employee_id = $this->employee->id;

                $employeeField->save();
            }
        }

        // After saving, you might want to reload the fields
        $this->loadFields();
    }

    public function updatedEmpId($value)
    {
        $this->auto = IdAutoGeneration::query()
            ->first();

        if ($this->auto?->deactivated) {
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

    public function submit()
    {
        $this->employee->name = $this->name;
        $this->employee->email = $this->email;
        $this->employee->birthDate = $this->birthDate;
        $this->employee->gender = $this->gender;
        $this->employee->phone = $this->phone;
        $this->employee->designation = $this->designation;
        $this->employee->department = $this->department;
        $this->employee->national_id = $this->national_id;
        $this->employee->emp_id = $this->emp_id;
        $this->employee->deactivated_at = $this->deactivated ? $this->employee->deactivated_at ?? now() : null;

        $this->employee->save();

        // Update job details
        $this->employee->jobDetail()->update([
            'type_of_employeement' => $this->type_of_employeement,
            'position_level' => $this->position_level,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'contract_details' => $this->contract_details,
            'employee_id' => $this->employee->id,
        ]);

        // Update salary details
        $this->employee->salary->update([
            'basic_salary' => $this->basic_salary,
            'deduct_nhif' => $this->deduct_nhif ? $this->employee->salary->deduct_nhif ?? now() : null,
            'deduct_payee' => $this->deduct_payee ? $this->employee->salary->deduct_payee ?? now() : null,
            'deduct_nssf' => $this->deduct_nssf ? $this->employee->salary->deduct_nssf ?? now() : null,
            'allow_personal_relief' => $this->allow_personal_relief ? $this->employee->salary->allow_personal_relief ?? now() : null,
        ]);

        $this->updateFields();

        // Update bank details
        $this->employee->bankDetails->update([
            'bank_name' => $this->bank_name,
            'account_name' => $this->account_name,
            'account_number' => $this->account_number,
            'branch_name' => $this->bank_branch,
            'employee_id' => $this->employee->id,
        ]);

        // Update next of kin details
        $this->employee->nextofkin()->update([
            'name' => $this->next_of_kin_name,
            'phone_number' => $this->next_of_kin_contact,
            'relationship' => $this->next_of_kin_relationship,
            'file_number' => $this->file_number,
            'file_path_value' => $this->file_path_value,
            'file_name' => $this->file_name,
        ]);

        // Update statutory details
        $this->employee->statutory->update([
            'nssf_number' => $this->nssf_number,
            'nhif_number' => $this->nhif_number,
            'kra_pin' => $this->kra_pin,
        ]);

        // $customPath = 'public/employees/documents';

        // // Validate and store the files using the custom path pattern
        // // Null check and store documents
        // if ($this->front_id) {
        //     $frontIdPath = $this->front_id->store('employee-documents');
        //     $frontIdName = $this->front_id->getClientOriginalName();
        //     $frontIdHashName = $this->front_id->hashName();
        // } else {
        //     $frontIdPath = null;
        //     $frontIdName = null;
        //     $frontIdHashName = null;
        // }

        // if ($this->back_of_id) {
        //     $backOfIdPath = $this->back_of_id->store('employee-documents');
        //     $backOfIdName = $this->back_of_id->getClientOriginalName();
        //     $backOfIdHashName = $this->back_of_id->hashName();
        // } else {
        //     $backOfIdPath = null;
        //     $backOfIdName = null;
        //     $backOfIdHashName = null;
        // }

        // if ($this->cv) {
        //     $cvPath = $this->cv->store('employee-documents');
        //     $cvName = $this->cv->getClientOriginalName();
        //     $cvHashName = $this->cv->hashName();
        // } else {
        //     $cvPath = null;
        //     $cvName = null;
        //     $cvHashName = null;
        // }

        // if ($this->kcse_certificate) {
        //     $kcseCertificatePath = $this->kcse_certificate->store('employee-documents');
        //     $kcseCertificateName = $this->kcse_certificate->getClientOriginalName();
        //     $kcseCertificateHashName = $this->kcse_certificate->hashName();
        // } else {
        //     $kcseCertificatePath = null;
        //     $kcseCertificateName = null;
        //     $kcseCertificateHashName = null;
        // }

        // if ($this->kcpe_certificate) {
        //     $kcpeCertificatePath = $this->kcpe_certificate->store('employee-documents');
        //     $kcpeCertificateName = $this->kcpe_certificate->getClientOriginalName();
        //     $kcpeCertificateHashName = $this->kcpe_certificate->hashName();
        // } else {
        //     $kcpeCertificatePath = null;
        //     $kcpeCertificateName = null;
        //     $kcpeCertificateHashName = null;
        // }

        // if ($this->other) {
        //     $otherPath = $this->other->store('employee-documents');
        //     $otherName = $this->other->getClientOriginalName();
        //     $otherHashName = $this->other->hashName();
        // } else {
        //     $otherPath = null;
        //     $otherName = null;
        //     $otherHashName = null;
        // }

        // // Save the file paths to the database
        // $this->employee->document()->update([
        //     'front_id' => $frontIdName,
        //     'back_of_id' => $backOfIdName,
        //     'cv' => $cvName,
        //     'kcse_certficate' => $kcseCertificateName,
        //     'kcpe_certficate' => $kcpeCertificateName,
        //     'other' => $otherName,
        //     'front_id_path' => $frontIdPath,
        //     'back_of_id_path' => $backOfIdPath,
        //     'cv_path' => $cvPath,
        //     'kcse_certificate_path' => $kcseCertificatePath,
        //     'kcpe_certificate_path' => $kcpeCertificatePath,
        //     'other_path' => $otherPath,
        // ]);

        return redirect(route('employees.view-employees'))->with('message.success', ' Employee updated successfully!');
    }

    public function render()
    {
        $banks = Bank::query()->get();
        $departments = DB::table('departments')->get();
        $designations = DB::table('designations')->get();

        $genders = Gender::query()
            ->orderBy('name', 'asc')
            ->get();
        $maritalStatuses = MaritalStatus::query()
            ->orderBy('name', 'asc')
            ->get();
        $positionLevels = PositionLevel::query()
            ->orderBy('name', 'asc')
            ->get();
        $typeOfEmployments = TypeOfEmployeement::query()
            ->orderBy('name', 'asc')
            ->get();

        return view('livewire.employees.edit-employees', compact('departments', 'designations', 'banks', 'genders', 'maritalStatuses', 'positionLevels', 'typeOfEmployments'));
    }

    public function removeSection(int $section_idx): void
    {
        array_splice($this->sections, $section_idx, 1);
    }

    public function addField($cardIndex)
    {
        $cardTitle = $this->cards[$cardIndex]['title'];
        $this->existingFieldTitles = EmployeeField::where('type', $cardTitle)->pluck('title')->toArray();

        // Add a new field to the appropriate card based on the card title
        if ($cardTitle === 'Income') {
            $this->addIncomeField($cardIndex, $this->existingFieldTitles);
        } elseif ($cardTitle === 'Deductions') {
            $this->addDeductionsField($cardIndex, $this->existingFieldTitles);
        }
    }

    public function addNewField($cardIndex)
    {
        $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
    }

    public function addIncomeField($cardIndex, $existingTitles)
    {
        // Add existing field titles to the card fields array
        if ($existingTitles) {
            foreach ($existingTitles as $title) {
                $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => $title, 'value' => '', 'type' => ''];
            }
        } else {
            // If no existing titles, add an empty field
            $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
        }
    }

    public function addDeductionsField($cardIndex, $existingTitles)
    {
        // Add existing field titles to the card fields array
        if ($existingTitles) {
            foreach ($existingTitles as $title) {
                $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => $title, 'value' => '', 'type' => ''];
            }
        } else {
            // If no existing titles, add an empty field
            $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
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
        $this->existingFieldTitles = EmployeeField::where('type', $cardTitle)->pluck('title')->toArray();
        $this->cards[$cardIndex]['fields'][] = ['id' => null, 'title' => '', 'value' => '', 'type' => ''];
    }
}
