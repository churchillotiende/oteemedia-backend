<?php

namespace Tests\Feature\Livewire\Employees;

use App\Livewire\Employees\SaveEmployee;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SaveEmployeeTest extends TestCase
{
    use RefreshDatabase;

    public ?User $user;

    public ?Employee $employee;

    // public function setUp(): void
    // {
    //     parent::setUp();
    //     $this->user = User::factory()->create();
    //     $this->actingAs($this->user);
    // }

    /** @test */
    public function test_can_create_employee(): void
    {
        $this->markTestIncomplete();

        return;

        $this->employee = Employee::factory()->create();

        $data = [
            'name' => $this->employee?->name,
            'email' => $this->employee?->email,
            'gender_id' => $this->employee->gender?->id,
            'department_id' => $this->employee->department?->id,
            'designation_id' => $this->employee->designation?->id,
            'surname' => $this->employee?->surname,
            'phone' => '123456789',
            'national_id' => '12345678',
            'birthDate' => '1990-01-01',
            'marital_status_id' => $this->employee->maritalStatus?->id,
            'type_of_employment_id' => $this->employee->typeOfEmployment?->id,
        ];

        Livewire::test(SaveEmployee::class)
            ->set($data)
            ->call('store');

        // Check database for correct entries
        $this->assertDatabaseHas('employees', [
            'email' => $data['email'],
            'name' => $data['name'],
            'surname' => $data['surname'],
        ]);
    }
}
