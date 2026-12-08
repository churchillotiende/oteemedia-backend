<?php

namespace Database\Factories;

use App\Enum\Priority;
use App\Enum\Status;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\Partner;
use App\Models\Project;
use App\Models\ProjectDonor;
use App\Models\ProjectEmployee;
use App\Models\ProjectPartner;
use App\Models\ProjectThematicArea;
use App\Models\Shared\ThematicArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(),
            'description' => fake()->sentences(asText: true),
            'priority' => fake()->randomElement(Priority::cases())->value,
            'status' => fake()->randomElement(Status::cases())->value,
            'start_date' => $start_date = fake()->date(),
            'end_date' => fake()->dateTimeBetween($start_date, 'now'),
            'reference_no' => 'PR-'.fake()->randomNumber(4),
            'user_id' => User::query()->inRandomOrder()->first()->id,
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Project $project) {
            Employee::query()->whereIn('email', ['employee1@oteelabs.co.ke', 'employee2@oteelabs.co.ke'])->get()->each(function (Employee $employee) use ($project) {
                ProjectEmployee::query()
                    ->create([
                        'project_id' => $project->id,
                        'employee_id' => $employee->id,
                    ]);
            });

            Partner::query()->limit(5)->get()->each(function (Partner $partner) use ($project) {
                ProjectPartner::query()
                    ->create([
                        'project_id' => $project->id,
                        'partner_id' => $partner->id,
                    ]);
            });

            Donor::query()->limit(5)->get()->each(function (Donor $donor) use ($project) {
                ProjectDonor::query()
                    ->create([
                        'project_id' => $project->id,
                        'donor_id' => $donor->id,
                    ]);
            });

            ThematicArea::query()->limit(5)->get()->each(function (ThematicArea $thematicArea) use ($project) {
                ProjectThematicArea::query()
                    ->create([
                        'project_id' => $project->id,
                        'thematic_area_id' => $thematicArea->id,
                    ]);
            });
        });
    }
}
