<?php

namespace Database\Seeders;

use App\Models\Accounts\OtherIncome;
use App\Models\FinancialPeriod;
use App\Models\GeneralSetting;
use App\Models\Grant;
use App\Models\Requisitions\TravelRequisition;
use App\Models\SalaryAdvance;
use App\Models\Travel;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DevDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory(50)->create();

        for ($i = 0; $i < 11; $i++) {
            $role = Role::create(['name' => fake()->unique()->sentence(6, true)]);
            $role->givePermissionTo(
                Permission::inRandomOrder()->limit(fake()->numberBetween(2, 8))->get()
            );
        }

        \App\Models\Partner::factory()->for(
            \App\Models\User::factory()->create([
                'email' => 'partner1@oteelabs.co.ke',
            ])
        )->create();
        \App\Models\Partner::factory(10)->for(\App\Models\User::factory()->create())->create();

        \App\Models\Shared\ThematicArea::factory(20)->create();

        $templateFields = \App\Models\Proposals\ProposalTemplateField::factory(5);
        $templateSubSections = \App\Models\Proposals\ProposalTemplateSubSection::factory(5)->has($templateFields, 'templateFields');
        $templateSections = \App\Models\Proposals\ProposalTemplateSection::factory(5)->has($templateSubSections, 'subSections');
        \App\Models\Proposals\ProposalTemplate::factory(11)
            ->has($templateSections, 'sections')
            ->create();

        \App\Models\Proposals\Proposal::factory(30)->create();
        \App\Models\Knowledgebase\KnowledgebaseCategory::factory(20)->create();
        \App\Models\Knowledgebase\KnowledgebasePublication::factory(20)->create();

        \App\Models\Knowledgebase\Policy::factory(20)->create();
        \App\Models\Tax::query()->insert([
            ['name' => 'VAT', 'tax' => 16],
            ['name' => 'VAT', 'tax' => 14],
            ['name' => 'WITHHOLDING VAT', 'tax' => 5],
            ['name' => 'WITHHOLDING INCOME', 'tax' => 2],
            ['name' => 'EXEMPT', 'tax' => 0],
        ]);

        $this->call(EmployeeSalarySeeder::class);
        $this->call(EmployeeSeeder::class);

        GeneralSetting::query()
            ->create([
                'name' => 'OteeLabs',
                'code' => 'oteelabs',
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
                'email' => 'info@oteelabs.org',
                'kra_pin' => fake()->regexify('[A-Z][A-Z0-9]{8}'),
            ]);

        \App\Models\Donor::factory(10)->create();

        \App\Models\Project::factory(10)->create();
        \App\Models\Task::factory(10)->create();

        // \App\Models\TimeEntry::withoutEvents(function () {
        // \App\Models\TimeEntry::factory(10)->create();
        // });
        // \App\Models\ProjectTimeEntry::factory(10)->create();

        \App\Models\Supplier::factory(10)->create();
        \App\Models\LeaveType::factory(4)->create();
        \App\Models\Leave::factory(10)->create();
        \App\Models\FirstLevelApproval::factory(10)->create();
        \App\Models\Holiday::factory(10)->create();
        \App\Models\LeavePeriod::factory(10)->create();
        \App\Models\Requisition::factory(10)->create();
        \App\Models\Procurement\Imprest::factory(10)->create();
        Travel::factory(10)->create();
        TravelRequisition::factory(10)->create();
        Grant::factory(10)->create();
        OtherIncome::factory(10)->create();
        FinancialPeriod::factory()->openForCurrentYear()->create();
        SalaryAdvance::factory(10)->create();

        \App\Models\Sellable::factory(20)->create();
    }
}
