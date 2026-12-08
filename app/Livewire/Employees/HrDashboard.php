<?php

namespace App\Livewire\Employees;

use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class HrDashboard extends Component
{
    public $maleCount;

    public $femaleCount;

    public $genderData = [];

    public $contract_data = [];

    public $department_data = [];

    public $service_years_data = [];

    public $age_groups_data = [];

    public $activeCount;

    public $deactivatedCount;

    public function mount()
    {
        // Retrieve the count of male and female employees
        // $this->maleCount = Employee::where('gender', 'male')->count();
        // $this->femaleCount = Employee::where('gender', 'female')->count();
        $this->loadGenderData();
        $this->loadContractData();
        $this->loadDepartment();
        $this->loadServiceYears();
        $this->loadAgeGroups();
        $this->activeCount = Employee::whereNull('deactivated_at')->count();
        $this->deactivatedCount = Employee::whereNotNull('deactivated_at')->count();
    }

    private function loadGenderData()
    {
        $genderData = DB::table('employees')
            ->join('genders', 'employees.gender_id', '=', 'genders.id')
            ->select('genders.name', DB::raw('COUNT(*) as count'))
            ->groupBy('genders.name')
            ->get();

        $this->genderData = $genderData->pluck('count', 'name')->toArray();
    }

    public function loadServiceYears()
    {
        // Define service year categories
        $serviceYearCategories = [
            '0-1' => [0, 1],
            '2-5' => [2, 5],
            '6-10' => [6, 10],
            '11-15' => [11, 15],
            '16-20' => [16, 20],
            '21+' => [21, 999], // Change 999 to a higher value if needed
        ];

        // Initialize service year data array
        $this->service_years_data = array_fill_keys(array_keys($serviceYearCategories), 0);

        // Fetch data from the database
        $serviceYears = DB::table('job_details')
            ->selectRaw('TIMESTAMPDIFF(YEAR, start_date, NOW()) as service_years, COUNT(*) as count')
            ->whereNull('job_details.deleted_at') // Exclude soft-deleted records
            ->groupBy('service_years')
            ->get();

        // Assign employees to service year categories
        foreach ($serviceYears as $serviceYear) {
            $years = (int) $serviceYear->service_years;
            foreach ($serviceYearCategories as $category => $range) {
                if ($years >= $range[0] && $years <= $range[1]) {
                    $this->service_years_data[$category] += $serviceYear->count;
                    break;
                }
            }
        }
    }

    public function loadContractData()
    {
        $contractCounts = DB::table('job_details')
            ->join('type_of_employeements', 'job_details.type_of_employment_id', 'type_of_employeements.id')
            ->whereNull('job_details.deleted_at') // Exclude soft-deleted records
            ->select('type_of_employeements.name', DB::raw('COUNT(*) as count'))
            ->groupBy('type_of_employeements.name')
            ->get();
        $this->contract_data = $contractCounts->pluck('count', 'name')->toArray();
    }

    public function loadDepartment()
    {
        $departments = DB::table('employees')
            ->join('departments', 'employees.department_id', 'departments.id')
            ->select('departments.name', DB::raw('COUNT(*) as count'))
            ->groupBy('departments.name')
            ->get();

        $this->department_data = $departments->pluck('count', 'name')->toArray();
    }

    public function loadAgeGroups()
    {
        // Calculate age based on birth date
        $ageGroups = DB::table('employees')
            ->selectRaw('FLOOR(DATEDIFF(NOW(), birthDate) / 365) as age, COUNT(*) as count')
            ->groupBy('age')
            ->get();

        // Define age group ranges
        $ageGroupRanges = [
            '0-20' => [0, 20],
            '21-30' => [21, 30],
            '31-40' => [31, 40],
            '41-50' => [41, 50],
            '51-60' => [51, 60],
            '61+' => [61, 999], // Change 999 to a higher value if needed
        ];

        // Initialize age group counts
        $this->age_groups_data = array_fill_keys(array_keys($ageGroupRanges), 0);

        // Assign employees to age groups
        foreach ($ageGroups as $ageGroup) {
            $age = (int) $ageGroup->age;
            foreach ($ageGroupRanges as $range => $limits) {
                if ($age >= $limits[0] && $age <= $limits[1]) {
                    $this->age_groups_data[$range] += $ageGroup->count;
                    break;
                }
            }
        }
    }

    public function render()
    {
        $currentDate = Carbon::now();

        $upcomingBirthDays = Employee::where('birthDate', '>=', $currentDate)
            ->take(5) // Limit to 5 records
            ->get();

        $currentlyOnLeave = Leave::where('start_date', '>', $currentDate)
            ->select('employee', 'no_of_days', 'leave_type', 'delegated_to', 'start_date', 'end_date')
            // ->limit(5)
            ->groupBy('employee', 'no_of_days', 'leave_type', 'delegated_to', 'start_date', 'end_date')
            ->get();

        return view('livewire.employees.hr-dashboard', compact('upcomingBirthDays', 'currentlyOnLeave'));
    }
}
