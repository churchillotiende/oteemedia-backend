<?php

namespace App\Models;

use App\Models\Employees\Settings\Gender;
use App\Models\Employees\Settings\MaritalStatus;
use App\Models\Employees\Settings\PositionLevel;
use App\Models\Employees\Settings\TypeOfEmployeement;
use App\Models\Knowledgebase\Appraisal;
use App\Models\Knowledgebase\Appraisals\AppraisalTemplate;
use App\Models\Payroll\SalaryRule;
use App\Models\Payroll\SalaryStructure;
use App\Models\Payroll\SalaryStructureAmount;
use App\Models\Payroll\SalaryStructureEmployee;
use App\Models\Shared\IdAutoGeneration;
use Hash;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class Employee extends Model
{
    use HasFactory, Notifiable,SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'birthDate',
        'employee_id',
        'national_id',
        'company',
        'holidays',
        'leaves',
        'clients',
        'projects',
        'phone',
        'department_id',
        'designation_id',
        'marital_status_id',
        'type_of_employment_id',
        'gender_id',
        'tasks',
        'assets',
        'timing_sheets',
        'surname',
        'deactivated_at',
        'emp_id',
        'reason_why_disabled',
        'date_disabled',
        'user_id',
    ];

    protected static function booted(): void
    {
        static::created(function (Employee $employee) {
            $first_name = $employee->name;
            $last_name = $employee->surname;
            $user = User::query()->create([
                'first_name' => $first_name,
                'email' => $employee->email,
                'surname' => $last_name,
                'phone_number' => $employee->phone,
                'gender' => $employee->gender?->name,
                'id_number' => $employee->national_id,
                'religion' => '',
                'country' => '',
                'marital_status' => $employee->maritalStatus?->name,
                'birthday' => $employee->birthDate ?? '',
                'address' => '',
                'employee_id' => $employee->id,
                'avatar' => $employee->avatar,
                'password_invalidated_at' => now(),
                'password' => Hash::make('password'),

                // You may add other user fields here...
            ]);
            $employee->user_id = $user->id;
            $employee->save();

            // Ensure uniqueness of name_key and replace similar fields for associated EmployeeFields
            foreach ($employee->fields as $field) {
                if ($field->isDirty('name')) {
                    $field->name_key = strtolower(str_replace(' ', '', $field->name));
                    EmployeeField::where('employee_id', $field->employee_id)
                        ->where('name_key', $field->name_key)
                        ->where('id', '<', $field->id) // Keep only the latest record
                        ->delete();
                }
            }
        });

        static::updating(function (Employee $employee) {
            if ($employee->user) {

                $employee->user->update([
                    'first_name' => $employee->name,
                    'email' => $employee->email,
                    'surname' => $employee->surname,
                    'phone_number' => $employee->phone,
                    'gender' => $employee->gender?->name,
                    'id_number' => $employee->national_id,
                    'religion' => '',
                    'country' => '',
                    'marital_status' => $employee->maritalStatus?->name,
                    'birthday' => $employee->birthDate ?? '',
                    'address' => '',
                    'employee_id' => $employee->id,
                    'avatar' => $employee->avatar,

                ]);
            }

            foreach ($employee->fields as $field) {
                if ($field->isDirty('name')) {
                    $field->name_key = strtolower(str_replace(' ', '', $field->name));
                    EmployeeField::where('employee_id', $field->employee_id)
                        ->where('name_key', $field->name_key)
                        ->where('id', '<', $field->id) // Keep only the latest record
                        ->delete();
                }
            }
        });
    }

    public static function generateUniqueEmail($email)
    {
        $baseEmail = $email;
        $suffix = 1;

        while (User::where('email', $email)->exists()) {
            $email = preg_replace('/@/', '+'.$suffix.'@', $baseEmail, 1);
            $suffix++;
        }

        return $email;
    }

    protected function deleteEarlierRecords()
    {
        // Delete earlier records for the same employee and name_key
        EmployeeField::where('employee_id', $this->employee_id)
            // ->where('name_key', $this->name_key)
            ->where('id', '<', $this->id) // Keep only the latest record
            ->delete();
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'employee_id', 'id');
    }

    public function salary(): HasOne
    {
        return $this->hasOne(Salary::class, 'employee_id', 'id');
    }

    public function jobDetail(): HasOne
    {
        return $this->hasOne(JobDetail::class, 'employee_id');
    }

    public function fields(): HasMany
    {
        return $this->hasMany(EmployeeField::class, 'employee_id');
    }

    public function sections(): HasMany
    {
        return $this->hasMany(EmployeeSection::class, 'emp_id');
    }

    public function allowances()
    {
        // return $this->has
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(Leave::class, 'employee_id');
    }

    public function bankDetails(): HasOne
    {
        return $this->hasOne(EmployeeBankDetails::class, 'employee_id');
    }

    public function nextofkin(): HasOne
    {
        return $this->hasOne(NextOfKin::class, 'employee_id');
    }

    public function statutory(): HasOne
    {
        return $this->hasOne(Statutory::class, 'employee_id');
    }

    public function document(): HasOne
    {
        return $this->hasOne(EmployeeDocument::class, 'employee_id');
    }

    public function payrollData()
    {
        return $this->hasMany(PayrollData::class, 'employee_id');
    }

    public function issues(): BelongsToMany
    {
        return $this->belongsToMany(Issue::class, 'user_issues');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function entitlements()
    {
        return $this->hasMany(Entitlement::class, 'employee_id');
    }

    public function travels(): BelongsToMany
    {
        return $this->belongsToMany(Travel::class, 'employee_travels');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function typeOfEmployment(): BelongsTo
    {
        return $this->belongsTo(TypeOfEmployeement::class, 'type_of_employment_id');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class, 'designation_id');
    }

    public function positionLevel(): BelongsTo
    {
        return $this->belongsTo(PositionLevel::class, 'position_level_id');
    }

    public function projects(): HasManyThrough
    {
        return $this->hasManyThrough(
            Project::class, // An employee has many projects
            ProjectEmployee::class, // Through the project_employee pivot
            'employee_id', // Foreign key on ProjectEmployee: 'project_employees.employee_id'
            'id', // Foreign Key on Project: 'projects.id'
            'id', // Local Key on Employee: 'employees.id'
            'project_id' // Local Key on ProjectEmployee: 'project_employees.project_id'
        );
    }

    public function projectEmployees(): HasMany
    {
        return $this->hasMany(Project::class, 'employee_id');
    }

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class, 'gender_id');
    }

    public function maritalStatus(): BelongsTo
    {
        return $this->belongsTo(MaritalStatus::class, 'marital_status_id');
    }

    public function idAutoGeneration(): BelongsTo
    {
        return $this->belongsTo(IdAutoGeneration::class, 'emp_id');
    }

    public function salaryStructure(): HasOneThrough
    {
        return $this->hasOneThrough(
            SalaryStructure::class,
            SalaryStructureEmployee::class,
            'employee_id', // Key on intermediate model
            'id', // Key on final model
            'id', // local key
            'salary_structure_id', // local key of intermediate model
        );
    }

    public function salaryRules(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryRule::class,
            EmployeeField::class,
            'employee_id', // Key on intermediate model
            'id', // Key on the final model
            'id', // local key
            'salary_rule_id', // local key of intermediate model
        );
        // ->whereNull(\DB::raw('salary_rules.deleted_at'))
        // ->whereNull(\DB::raw('employee_fields.deleted_at'));
    }

    public function earningRules(): HasManyThrough
    {
        return $this->salaryRules()
            ->where(\DB::raw('salary_rules.type'), SalaryRule::TYPE_EARNING);
    }

    public function deductionRules(): HasManyThrough
    {
        return $this->salaryRules()
            ->where(\DB::raw('salary_rules.type'), SalaryRule::TYPE_DEDUCTION);
    }

    public function deductionRulesPercentageBasic(): HasManyThrough
    {
        return $this->deductionRules()
            ->where(\DB::raw('salary_rules.amount_type'), SalaryRule::AMOUNT_PERCENTAGE)
            ->where(\DB::raw('salary_rules.deducts_from'), SalaryRule::DEDUCTS_BASIC);
    }

    public function deductionRulesPercentageGross(): HasManyThrough
    {
        return $this->deductionRules()
            ->where(\DB::raw('salary_rules.amount_type'), SalaryRule::AMOUNT_PERCENTAGE)
            ->where(\DB::raw('salary_rules.deducts_from'), SalaryRule::DEDUCTS_GROSS);
    }

    public function salaryAmounts(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryStructureAmount::class,
            SalaryStructureEmployee::class,
            'employee_id', // Key on intermediate model
            'salary_structure_id', // Key on final model
            'id', // local key
            'salary_structure_id', // local key of intermediate model
        );
    }

    public function salaryEarningsTaxable(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryStructureAmount::class,
            SalaryStructureEmployee::class,
            'employee_id', // Key on intermediate model
            'salary_structure_id', // Key on final model
            'id', // local key
            'salary_structure_id', // local key of intermediate model
        )
            ->where('type', SalaryStructureAmount::TYPE_EARNING)
            ->where('is_taxable', true);
    }

    public function salaryDeductionsTaxable(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryStructureAmount::class,
            SalaryStructureEmployee::class,
            'employee_id', // Key on intermediate model
            'salary_structure_id', // Key on final model
            'id', // local key
            'salary_structure_id', // local key of intermediate model
        )
            ->where('type', SalaryStructureAmount::TYPE_DEDUCTION)
            ->where('is_taxable', true);
    }

    public function salaryEarningsUntaxable(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryStructureAmount::class,
            SalaryStructureEmployee::class,
            'employee_id', // Key on intermediate model
            'salary_structure_id', // Key on final model
            'id', // local key
            'salary_structure_id', // local key of intermediate model
        )
            ->where('type', SalaryStructureAmount::TYPE_EARNING)
            ->where('is_taxable', false);
    }

    public function salaryDeductionsUntaxable(): HasManyThrough
    {
        return $this->hasManyThrough(
            SalaryStructureAmount::class,
            SalaryStructureEmployee::class,
            'employee_id', // Key on intermediate model
            'salary_structure_id', // Key on final model
            'id', // local key
            'salary_structure_id', // local key of intermediate model
        )
            ->where('type', SalaryStructureAmount::TYPE_DEDUCTION)
            ->where('is_taxable', false);
    }

    public function leaveApprovers(): HasMany
    {
        return $this->hasMany(LeaveApprovers::class, 'employee_id');
    }

    public function appraisals(): BelongsToMany
    {
        return $this->belongsToMany(Appraisal::class, 'appraisal_employee');
    }

    public function task(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function appraisalTemplate()
    {
        return $this->belongsTo(AppraisalTemplate::class, 'appraisal_template_employee');
    }
}
