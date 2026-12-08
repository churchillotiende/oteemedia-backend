<?php

namespace Tests\Feature\Models;

use App\Models\Employee;
use App\Models\Employees\Settings\Gender;
use App\Models\Employees\Settings\MaritalStatus;
use App\Models\Employees\Settings\TypeOfEmployeement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**@test */

    public function test_can_create_employee()
    {
        $employee = Employee::factory()->create();

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
        ]);
    }

    public function test_has_a_user_relation()
    {
        $employee = Employee::factory()->create();

        $this->assertInstanceOf(User::class, $employee->user);
        $this->assertEquals($employee->id, $employee->user->employee_id);
    }

    /** @test */
    public function test_can_create_a_user_when_employee_is_created()
    {
        $employee = Employee::factory()->create();

        $this->assertDatabaseHas('users', [
            'employee_id' => $employee->id,
            'email' => $employee->email,
        ]);
    }

    /** @test */
    public function test_updates_the_user_when_employee_is_updated()
    {
        $employee = Employee::factory()->create();
        $user = User::where('employee_id', $employee->id)->first();

        $newEmail = 'newemail@example.com';
        $employee->update(['email' => $newEmail]);

        $this->assertEquals($newEmail, $user->fresh()->email);
    }

    /** @test */
    public function test_has_gender_relation()
    {
        $gender = Gender::factory()->create();
        $employee = Employee::factory()->create(['gender_id' => $gender->id]);

        $this->assertInstanceOf(Gender::class, $employee->gender);
        $this->assertEquals($gender->id, $employee->gender->id);
    }

    /** @test */
    public function test_has_marital_status_relation()
    {
        $maritalStatus = MaritalStatus::factory()->create();
        $employee = Employee::factory()->create(['marital_status_id' => $maritalStatus->id]);

        $this->assertInstanceOf(MaritalStatus::class, $employee->maritalStatus);
        $this->assertEquals($maritalStatus->id, $employee->maritalStatus->id);
    }

    /** @test */
    public function test_has_type_of_employment_relation()
    {
        $typeOfEmployment = TypeOfEmployeement::factory()->create();
        $employee = Employee::factory()->create(['type_of_employment_id' => $typeOfEmployment->id]);

        $this->assertInstanceOf(TypeOfEmployeement::class, $employee->typeOfEmployment);
        $this->assertEquals($typeOfEmployment->id, $employee->typeOfEmployment->id);
    }
}
