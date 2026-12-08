<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->createCRUDPermissions('roles');

        $this->createCRUDPermissions('proposals');
        $this->createCRUDPermissions('thematic_areas');
        $this->createCRUDPermissions('proposal_templates');
        $this->createCRUDPermissions('knowledgebase_categories');
        $this->createCRUDPermissions('knowledgebase_publications');
        $this->createCRUDPermissions('policies');
        $this->createCRUDPermissions('payrolls');
        $this->createCRUDPermissions('payslips');

        $this->createCRUDPermissions('clients');
        $this->createCRUDPermissions('suppliers');
        $this->createCRUDPermissions('requisitions');
        $this->createCRUDPermissions('travel_requisitions');
        $this->createCRUDPermissions('purchase_orders');
        $this->createCRUDPermissions('debit_notes');
        $this->createCRUDPermissions('grants');
        $this->createCRUDPermissions('budgets');
        $this->createCRUDPermissions('invoices');
        $this->createCRUDPermissions('withholding_certificates');
        $this->createCRUDPermissions('payments');
        $this->createCRUDPermissions('credit_notes');
        $this->createCRUDPermissions('manual_journals');
        $this->createCRUDPermissions('account_charges');
        $this->createCRUDPermissions('taxes');
        $this->createCRUDPermissions('bank_accounts');
        $this->createCRUDPermissions('bank_reconciliations');
        $this->createCRUDPermissions('accounts');
        $this->createCRUDPermissions('financial_statements');
        $this->createCRUDPermissions('procurement');
        $this->createCRUDPermissions('finance');
        $this->createCRUDPermissions('banking');
        $this->createCRUDPermissions('refunds');
        $this->createCRUDPermissions('approval_workflows');
        $this->createCRUDPermissions('financial_periods');
        $this->createCRUDPermissions('director');
        $this->createCRUDPermissions('minutes');
        $this->createCRUDPermissions('schedules');
        $this->createCRUDPermissions('board_members');

        // ================================================
        // HR and Employee
        // ===============================================

        $this->createCRUDPermissions('leaves');
        $this->createCRUDPermissions('leave_periods');
        $this->createCRUDPermissions('final_level_approvals');
        $this->createCRUDPermissions('first_level_approvals');
        $this->createCRUDPermissions('advance_final_level_approvals');
        $this->createCRUDPermissions('advance_first_level_approvals');
        $this->createCRUDPermissions('leave_approvals');
        $this->createCRUDPermissions('leave_approvers');
        $this->createCRUDPermissions('payroll_data');
        $this->createCRUDPermissions('nhif_settings');
        $this->createCRUDPermissions('nssf_settings');
        $this->createCRUDPermissions('payee_settings');
        $this->createCRUDPermissions('income_taxes');
        $this->createCRUDPermissions('banks');
        $this->createCRUDPermissions('payeelists');
        $this->createCRUDPermissions('salaries');
        $this->createCRUDPermissions('leave_types');
        $this->createCRUDPermissions('entitlements');
        $this->createCRUDPermissions('salary_advances');
        $this->createCRUDPermissions('type_of_employeements');
        $this->createCRUDPermissions('marital_statuses');
        $this->createCRUDPermissions('position_levels');
        $this->createCRUDPermissions('id_auto_generations');
        $this->createCRUDPermissions('genders');
        $this->createCRUDPermissions('designations');
        $this->createCRUDPermissions('departments');
        $this->createCRUDPermissions('advances');
        $this->createCRUDPermissions('appraisals');
        $this->createCRUDPermissions('appraisal_employee');
        $this->createCRUDPermissions('appraisal_supervisor');
        $this->createCRUDPermissions('appraisal_templates');

        $this->createCRUDPermissions('employees');
        $this->createCRUDPermissions('holidays');

        // Derrick tables
        $this->createCRUDPermissions('sub_region_nodes');
        $this->createCRUDPermissions('countries');
        $this->createCRUDPermissions('partners');
        $this->createCRUDPermissions('donors');
        $this->createCRUDPermissions('projects');
        $this->createCRUDPermissions('budget');
        $this->createCRUDPermissions('discuss');
        $this->createCRUDPermissions('tasks');
        $this->createCRUDPermissions('milestones');
        $this->createCRUDPermissions('issues');
        $this->createCRUDPermissions('time_entries');
        $this->createCRUDPermissions('assets');
        $this->createCRUDPermissions('asset_assigne');
        $this->createCRUDPermissions('asset_reports');
        $this->createCRUDPermissions('project_budget_reports');
        $this->createCRUDPermissions('milestone_reports');
        $this->createCRUDPermissions('project_reports');
        $this->createCRUDPermissions('task_reports');
        $this->createCRUDPermissions('timesheet_reports');
        $this->createCRUDPermissions('travel');
        $this->createCRUDPermissions('company-setting');
        $this->createCRUDPermissions('logo-setting');
        $this->createCRUDPermissions('timesheet_approval');
        $this->createCRUDPermissions('travel_approval');
        $this->createCRUDPermissions('account_transfers');
        $this->createCRUDPermissions('imprests');
        $this->createCRUDPermissions('other_incomes');
        $this->createCRUDPermissions('manual_journal_bank_account_items');
        $this->createCRUDPermissions('currency_conversion_rates');
        // =========================================================
        // Finally give the super admin all the above permissions
        // =========================================================
        $superAdmin = $this->createRole('super-admin');
        Permission::all()->each(fn (Permission $permission) => $permission->assignRole($superAdmin));
        // \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

        $this->createRole('Human Resources');
        $this->createRole('Administrator');
        $this->createRole('User/Employee');

        \DB::table('roles')->update([
            'is_read_only' => true,
        ]);
    }

    public function createRole(string $name): Role
    {
        return Role::query()->updateOrCreate(['name' => $name]);
    }

    public function createPermission(string $name): Permission
    {
        return Permission::query()->updateOrCreate(['name' => $name]);
    }

    public function createCRUDPermissions(string $name): void
    {
        $this->createPermission("$name.create");
        $this->createPermission("$name.view");
        $this->createPermission("$name.update");
        $this->createPermission("$name.delete");
        $this->createPermission("$name.import");
        $this->createPermission("$name.export");
        $this->createPermission("$name.approve");
    }
}
