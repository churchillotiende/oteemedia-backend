<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Employees\Settings\Gender::factory(3)->create();
        \App\Models\Employees\Settings\MaritalStatus::factory(3)->create();
        \App\Models\Employees\Settings\PositionLevel::factory(3)->create();
        \App\Models\Employees\Settings\TypeOfEmployeement::factory(2)->create();
        \App\Models\Shared\IdAutoGeneration::factory(1)->create();
        \App\Models\Department::factory(4)->create();
        \App\Models\Designation::factory(4)->create();
        \App\Models\Department::factory(10)->create();

        $employee1 = \App\Models\Employee::factory()->create(['email' => 'employee1@oteelabs.co.ke']);
        $employee1->user->password_invalidated_at = null;
        $employee1->user->save();
        $employee1->user->assignRole('super-admin');

        $employee2 = \App\Models\Employee::factory()->create(['email' => 'employee2@oteelabs.co.ke']);
        $employee2->user->password_invalidated_at = null;
        $employee2->user->save();
        $employee2->user->assignRole('super-admin');

        \App\Models\Employee::factory(10)->create();
        \App\Models\JobDetail::factory(10)->create();
    }
}
