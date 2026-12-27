<x-nav.side.link title="Profile" icon="la-user" href="{{ route('account.profile') }}" />

@can('director.view')
    <x-nav.side.menu title="Director's" icon="la-user">
        @can('board_members.view')
            <x-nav.side.link title="Board Members List" href="{{ route('board_members.index') }}" />
        @endcan
        @can('requisitions.view')
            <x-nav.side.link title="Requisitions" href="{{ route('director-requisition.index') }}" />
        @endcan
        @can('requisitions.view')
            <x-nav.side.link title="Travel Requisitions" href="{{ route('director-travel-requisitions.index') }}" />
        @endcan
        @can('schedules.view')
            <x-nav.side.link title="Task Scheduler" href="{{ route('schedules.index') }}" />
        @endcan
        @can('minutes.view')
            <x-nav.side.link title="Minutes" href="{{ route('minutes.index') }}" />
        @endcan
        @can('purchase_orders.view')
            <x-nav.side.link title="Purchase Order" href="{{ route('director-purchase-orders.index') }}" />
        @endcan

        @can('budgets.view')
            <x-nav.side.link title="Budgets" href="{{ route('director-budgets.index') }}" />
        @endcan
    </x-nav.side.menu>
    <x-nav.side.link title="Dashboard" icon="la-dashboard" href="{{ route('dashboard') }}" />
@endcan
@can(['ceo_dassboard.view'])
    <x-nav.side.link title="CEO Dashboard" icon="la-dashboard" href="{{ route('ceo.dashboard') }}" />
@endcan
@canany(['employees.view'])
    <x-nav.side.header title="HR" />

    <x-nav.side.link title="HR Dashboard" icon="la-dashboard" href="{{ route('hr.dashboard') }}" />

    @can('employees.view')
        <x-nav.side.link title="Employees List" icon="la-user" href="{{ route('employees.view-employees') }}" />
    @endcan

@endcanany
@canany(['holidays.view', 'entitlements.view', 'leaves.create', 'first_level_approvals.view', 'final_level_approvals.view'])
    <x-nav.side.menu title="Leaves" icon="la-calendar">
        @can('entitlements.view')
            <x-nav.side.link title="Leave Entitlement" href="{{ route('leave.entitlements.view') }}" />
        @endcan
        @canany(['leaves.create', 'do-employee-actions'])
            <x-nav.side.link title="Leave Request" href="{{ route('leave.requests.view') }}" />
        @endcanany

        @can('first_level_approvals.update')
            <x-nav.side.link title="Leave Approval" href="{{ route('leave.first-approval') }}" />
        @endcan
        @can('final_level_approvals.update')
            <x-nav.side.link title="Leave Approval" href="{{ route('leave.final-approval') }}" />
        @endcan
    </x-nav.side.menu>
@endcanany
@canany(['salary_advances.view', 'advance_first_level_approvals.view', 'advance_final_level_approvals.view', 'salary_advances.create', 'do-employee-actions'])
    <x-nav.side.menu title="Salary Advance" icon="la-money">
        @can('salary_advances.create')
            <x-nav.side.link title="Salary Advance Request" href="{{ route('salary-advances.list') }}" />
        @endcan
        @can('advance_first_level_approvals.update')
            <x-nav.side.link title="Approve" href="{{ route('salary-advance.approval.first') }}" />
        @endcan
        @can('advance_final_level_approvals.update')
            <x-nav.side.link title="Approve" href="{{ route('salary-advance.approval.final') }}" />
        @endcan
    </x-nav.side.menu>
@endcanany

@canany(['payroll_data.create', 'payroll_data.view'])
    <x-nav.side.menu title="Payroll" icon="la-file-invoice">
        <x-nav.side.link title="Payrolls" href="{{ route('payroll.salary-payrolls') }}" />
        <x-nav.side.link title="Salary Rules" href="{{ route('payroll.salary-rules') }}" />

        <x-nav.side.link title="Employee P9s" href="{{ route('payroll.salary-payrolls.p9s') }}" />
    </x-nav.side.menu>
@endcanany

@canany(['payroll_data.view', 'do-employee-actions'])
    <x-nav.side.link title="Payslips" href="{{ route('payroll.payslips') }}" icon="la-receipt" />
@endcanany

@canany(['projects.view', 'budget.view', 'discuss.view', 'issues.view', 'time_entries.view', 'travel.view', 'proposal_templates.view', 'proposals.view'])

    <x-nav.side.header title="Projects and M&E" />
    @can('thematic_areas.view')
        <x-nav.side.link title="Thematic Areas" href="{{ route('thematic-areas') }}" icon="la-bullseye" />
    @endcan

    @canany(['sub_region_nodes.view', 'partners.view', 'donors.view'])
        <x-nav.side.menu title="Partners & Donors" icon="la-users">
            @can('sub_region_nodes.view')
                <x-nav.side.link title="Partners Regions" href="{{ route('partner.regions') }}" />
            @endcan
            @can('partners.view')
                <x-nav.side.link title="Partners List" href="{{ route('partner.list') }}" />
            @endcan
            @can('donors.view')
                <x-nav.side.link title="Donor List" href="{{ route('donor.list') }}" />
            @endcan
        </x-nav.side.menu>
    @endcanany

    @canany(['projects.view', 'budget.view', 'discuss.view', 'issues.view', 'time_entries.view', 'timesheet_approval.view', 'travel.view', 'do-employee-actions'])
        <x-nav.side.menu title="Projects" icon="la-rocket">
            @can('projects.view')
                <x-nav.side.link title="Home" href="{{ route('project.home') }}" />
                <x-nav.side.link title="Projects" href="{{ route('project.list') }}" />
            @endcan
            @can('budget.view')
                <x-nav.side.link title="Budget" href="{{ route('project.budget') }}" />
            @endcan
            @can('discuss.view')
                <x-nav.side.link title="Discuss" href="{{ route('project.chat') }}" />
            @endcan
            @can('issues.view')
                <x-nav.side.link title="Issues" href="{{ route('project.issues') }}" />
            @endcan
            @can('time_entries.view')
                <x-nav.side.link title="Timesheets" href="{{ route('project.timesheet.tasks') }}" />
            @endcan
            @can('timesheet_approval.view')
                <x-nav.side.link title="Timesheet Approval" href="{{ route('project.timesheet-approvals') }}" />
            @endcan

            @can('travel.view')
                <x-nav.side.link title="Travel" href="{{ route('travel.list') }}" />
            @endcan
            @can('travel_approval.view')
                <x-nav.side.link title="Travel Approval" href="{{ route('travel-approval.list') }}" />
            @endcan
        </x-nav.side.menu>
    @endcanany

    @canany(['proposal_templates.view', 'proposals.view'])
        <x-nav.side.menu title="Proposals" icon="la-layer-group">
            @can('proposal_templates.view')
                <x-nav.side.link title="Templates" href="{{ route('proposals.templates') }}" />
            @endcan
            @can('proposals.view')
                <x-nav.side.link title="Proposals" href="{{ route('proposals') }}" />
            @endcan
        </x-nav.side.menu>
    @endcanany
@endcanany

@canany(['procurement.view', 'assets.view', 'finance.view', 'banking.view'])
    <x-nav.side.header title="Administration" />
    @can('procurement.view')
        <x-nav.side.menu title="Procurement" icon="la-shopping-cart">
            @can('clients.view')
                <x-nav.side.link title="Clients" href="{{ route('clients.index') }}" />
            @endcan
            @can('suppliers.view')
                <x-nav.side.link title="Suppliers" href="{{ route('suppliers.index') }}" />
            @endcan

            @can('requisitions.view')
                <x-nav.side.link title="Requisitions" href="{{ route('requisition.index') }}" />
            @endcan

            @can('travel_requisitions.view')
                <x-nav.side.link title="Travel Requisitions" href="{{ route('travel-requisitions.index') }}" />
            @endcan

            @can('purchase_orders.view')
                <x-nav.side.link title="Purchase Order" href="{{ route('purchase-orders.index') }}" />
            @endcan
            {{-- @can('budgets.view')
                <x-nav.side.link title="Budgets" href="{{ route('procurement-budgets.index') }}" />
            @endcan --}}

            @can('debit_notes.view')
                <x-nav.side.link title="Debit Note" href="{{ route('debit-notes.index') }}" />
            @endcan
        </x-nav.side.menu>
    @endcan

    @canany(['assets.view', 'asset_assigne.view'])
        <x-nav.side.menu title="Assets Management" icon="la-laptop">
            @can('assets.view')
                <x-nav.side.link title="Assets" href="{{ route('asset.list') }}" icon="la-laptop" />
            @endcan
            @can('asset_assigne.view')
                <x-nav.side.link title="Asset Assigne" href="{{ route('asset.assigne-list') }}" icon="la-user" />
            @endcan
        </x-nav.side.menu>
    @endcanany

    @can('finance.view')
        <x-nav.side.header title="Finance" />
        <x-nav.side.menu title="Accounts" icon="la-money">
            @can('grants.view')
                <x-nav.side.link title="Grants" href="{{ route('grants.index') }}" />
            @endcan
            {{-- @can('other-incomes.view') --}}
            <x-nav.side.link title="Other Income" href="{{ route('other-incomes.list') }}" />
            {{-- @endcan --}}
            <x-nav.side.link title="Expenses" href="{{ route('expenses.index') }}" />

            @can('accounts.view')
                <x-nav.side.link title="Charts of Accounts" href="{{ route('accounts.index') }}" />
            @endcan
            @can('invoices.view')
                <x-nav.side.link title="Post Invoices" href="{{ route('invoices.index') }}" />
            @endcan

            {{-- TODO: Delete these and their accopanying controllers, models,etc
            @can('credit_notes.view')
                <x-nav.side.link title="Credit Notes" href="{{ route('credit-notes.index') }}" />
            @endcan
            @can('withholding_certificates.view')
                <x-nav.side.link title="Withholding Certificate" href="{{ route('withholding-certificates.index') }}" />
            @endcan
            @can('manual_journals.view')
                <x-nav.side.link title="Manual Journal" href="{{ route('manual-journals.index') }}" />
            @endcan --}}
            @can('requisitions.view')
                <x-nav.side.link title="Requisitions" href="{{ route('account-requisition.index') }}" />
            @endcan
            @can('requisitions.view')
                <x-nav.side.link title="Travel Requisitions" href="{{ route('accounts-travel-requisitions.index') }}" />
            @endcan

            @can('purchase_orders.view')
                <x-nav.side.link title="Purchase Order" href="{{ route('account-purchase-order.index') }}" />
            @endcan

            @can('invoices.view')
                <x-nav.side.link title="Journal Entries" href="{{ route('transactions') }}" />
            @endcan
            @can('financial_periods.view')
                <x-nav.side.link title="Financial Periods" href="{{ route('financial-periods.index') }}" />
            @endcan
            {{-- <x-nav.side.link title="Tax Returns" href="{{ route('tax-returns.index') }}" /> --}}
            {{-- <x-nav.side.link title="Return Acknowledgement" href="{{ route('return-acknowledgements.index') }}" /> --}}
            {{-- @can('purchase_orders.view')
        <x-nav.side.link title="Financial Statements" href="{{ route('accounts.index') }}" />
  @endcan --}}

        </x-nav.side.menu>
    @endcan

    @can('banking.view')
        <x-nav.side.menu title="Banking" icon="la-bank">
            @can('bank_accounts.view')
                <x-nav.side.link title="Account Transfers" href="{{ route('account-transfers.list') }}" />
            @endcan
            <x-nav.side.link title="Expense Payments" href="{{ route('expenses-payments.index') }}" />
            @can('account_charges.view')
                <x-nav.side.link title="Account Charges" href="{{ route('account-charges.index') }}" />
            @endcan
            {{-- TODO::Change roles here --}}
            @can('invoices.view')
                <x-nav.side.link title="Invoice Payments" href="{{ route('payments.index') }}" />
            @endcan
            @can('invoices.view')
                <x-nav.side.link title="Refunds" href="{{ route('refunds.index') }}" />
            @endcan
            @can('invoices.view')
                <x-nav.side.link title="Bank Reconciliation" href="{{ route('reconciliations.index') }}" />
            @endcan
            @can('invoices.view')
                <x-nav.side.link title="Payment Vouchers" href="{{ route('payment-vouchers.list') }}" />
            @endcan
            @can('invoices.view')
                <x-nav.side.link title="Cheques" href="{{ route('cheques.list') }}" />
            @endcan
            @can('payrolls.view')
                <x-nav.side.link title="Payroll Payments" href="{{ route('payroll-payments.list') }}" />
            @endcan
        </x-nav.side.menu>
    @endcan
@endcanany

@if(auth()->check() && auth()->user()->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'instructor', 'super-admin']))
    <x-nav.side.header title="Learning Management" />
    <x-nav.side.menu title="LMS" icon="la-graduation-cap">
        <x-nav.side.link title="Courses" href="{{ route('lms.courses') }}" />
        <x-nav.side.link title="Categories" href="{{ route('lms.categories') }}" />
        <x-nav.side.link title="Instructors" href="{{ route('lms.instructors') }}" />
        <x-nav.side.link title="Subscription Plans" href="{{ route('lms.subscription-plans') }}" />
    </x-nav.side.menu>
@endif

@canany(['knowledgebase_categories.view', 'appraisals.view', 'appraisal_employee.view', 'appraisal_supervisor.view', 'appraisal_templates.view', 'do-employee-actions'])
    <x-nav.side.header title="Knowledgebase" />
    <x-nav.side.menu title="Knowledgebase" icon="la-question">
        @can('knowledgebase_categories.view')
            <x-nav.side.link title="Categories" href="{{ route('knowledgebase.categories') }}" />
        @endcan
        @can('knowledgebase_publications.view')
            <x-nav.side.link title="Publications" href="{{ route('knowledgebase.publications') }}" />
        @endcan
        @can('policies.view')
            <x-nav.side.link title="Policies" href="{{ route('knowledgebase.policies') }}" />
        @endcan
        @can('appraisal_templates.view')
            <x-nav.side.link title="Appraisal Templates" href="{{ route('knowledgebase.staff-evaluations.index') }}" />
        @endcan
        @can('appraisal_employee.view')
            <x-nav.side.link title="Employee Appraisals" href="{{ route('appraisals.employee-appraisals.list') }}" />
        @endcan
        @can('appraisal_supervisor.view')
            <x-nav.side.link title="Supervisor Appraisals" href="{{ route('appraisals.supervisor-appraisals.list') }}" />
        @endcan
        @can('appraisals.view')
            <x-nav.side.link title="Appraisal Summary" href="{{ route('appraisals.summaries.list') }}" />
        @endcan
    </x-nav.side.menu>
@endcanany
@canany(['employees.view', 'payroll_data.export', 'leaves.view', 'reports.view', 'financial_statements.view', 'salary_advances.view'])
    <x-nav.side.header title="Reports" />
    @canany(['employees.view', 'payroll_data.view', 'leaves.view', 'do-employee-actions'])
        <x-nav.side.menu title="Employee Reports" icon="la-clipboard">
            @can('employees.view')
                <x-nav.side.link title="Active Employees" href="{{ route('employee-information.view') }}" />
            @endcan
            @can('employees.view')
                <x-nav.side.link title="Disabled Employees" href="{{ route('disabled-employees.index') }}" />
            @endcan
            @can('leaves.export')
                <x-nav.side.link title="Leaves" href="{{ route('leaves.report') }}" />
            @endcan
            @can('salary_advances.export')
                <x-nav.side.link title="Salary Advance" href="{{ route('salary-advances.report') }}" />
            @endcan
        </x-nav.side.menu>
    @endcanany

    @can('financial_statements.view')
        <x-nav.side.menu title="Financial Statements" icon="la-clipboard">
            <x-nav.side.link title="Balance Sheet" href="{{ route('balance-sheet') }}" />
            <x-nav.side.link title="Trial Balance" href="{{ route('trial-balance') }}" />
            <x-nav.side.link title="PNL Statement" href="{{ route('profit-and-loss') }}" />
            {{-- TODO::Return project reports --}}
            {{-- <x-nav.side.link title="Project Reports" href="{{ route('project-reports') }}" /> --}}
            <x-nav.side.link title="Donor Reports" href="{{ route('donor-reports') }}" />
            <x-nav.side.link title="Partner Reports" href="{{ route('partner-reports') }}" />
        </x-nav.side.menu>
    @endcan
@endcanany

@canany(['asset_reports.view', 'project_budget_reports.view', 'milestone_reports.view', 'project_reports.view', 'task_reportsview', 'timesheet_reports.view'])
    <x-nav.side.menu title="Project Reports" icon="la-rocket">
        @can('asset_reports.view')
            <x-nav.side.link title="Asset" href="{{ route('report.asset') }}" />
        @endcan
        @can('project_budget_reports.view')
            <x-nav.side.link title="Budget" href="{{ route('report.budget') }}" />
        @endcan
        @can('milestone_reports.view')
            <x-nav.side.link title="Milestone" href="{{ route('report.milestone') }}" />
        @endcan
        @can('project_reports.view')
            <x-nav.side.link title="Projects" href="{{ route('report.project') }}" />
        @endcan
        @can('task_reports.view')
            <x-nav.side.link title="Tasks" href="{{ route('report.tasks') }}" />
        @endcan
        @can('timesheet_reports.view')
            <x-nav.side.link title="Timesheet" href="{{ route('report.timesheet') }}" />
        @endcan
    </x-nav.side.menu>
@endcanany

@canany(['company-setting.view', 'banks.view', 'departments.view', 'designations.view', 'logo-setting.view'])
    <x-nav.side.header title="General Settings" />
    <x-nav.side.menu title="Company Setup" icon="la-building">
        @can('company-setting.view')
            <x-nav.side.link title="Company settings" href="{{ route('general-settings.list') }}" />
        @endcan
        @can('banks.view')
            <x-nav.side.link title="Bank Settings" href="{{ route('banks.index') }}" />
        @endcan
        @can('departments.view')
            <x-nav.side.link title="Departments" href="{{ route('department') }}" />
        @endcan
        @can('designations.view')
            <x-nav.side.link title="Designations" href="{{ route('designation') }}" />
        @endcan
        @can('logo-setting.view')
            <x-nav.side.link title="Logo setup" href="{{ route('logo-settings') }}" />
        @endcan
        @can('logo-setting.view')
            <x-nav.side.link title="System Codes" href="{{ route('system-codes.list') }}" />
        @endcan
    </x-nav.side.menu>
@endcanany

@can('roles.view')
    <x-nav.side.link title="Roles & Permissions" href="{{ route('settings.roles') }}" icon="la-key" />
@endcan
@canany(['leave_approvers.view', 'approval_workflows.view', 'banks.view', 'income_taxes.view', 'nssf_settings.view', 'nhif_settings.view', 'departments.view', 'designations.view', 'genders.view', 'marital_statuses.view', 'type_of_employeements.view', 'position_levels.view', 'id_auto_generations.view', 'advances.view'])
    <x-nav.side.menu title="System Settings" icon="la-gear">

        <x-nav.side.link title="Currency Conversion Rates" href="{{ route('currency-conversion-rates.list') }}" />
        @can('genders.view')
            <x-nav.side.link title="Genders" href="{{ route('gender.list') }}" />
        @endcan
        @can('marital_statuses.view')
            <x-nav.side.link title="Marital Statuses" href="{{ route('marital-status.list') }}" />
        @endcan
        @can('type_of_employeements.view')
            <x-nav.side.link title="Employment Types" href="{{ route('type-of-employeement.list') }}" />
        @endcan
        @can('position_levels.view')
            <x-nav.side.link title="Job Entry  Levels" href="{{ route('position-level.list') }}" />
        @endcan
        @can('id_auto_generations.view')
            <x-nav.side.link title="ID Auto Generation" href="{{ route('id-auto-generation.edit') }}" />
        @endcan
        {{-- @can('income_taxes.view') --}}
        <x-nav.side.link title="PAYE Settings" href="{{ route('payroll.settings.paye') }}" />
        {{-- @endcan --}}
        @can('nssf_settings.view')
            <x-nav.side.link title="NSSF Settings" href="{{ route('payroll.settings.nssf') }}" />
        @endcan
        @can('nhif_settings.view')
            <x-nav.side.link title="NHIF Settings" href="{{ route('payroll.settings.nhif') }}" />
        @endcan
        {{-- <x-nav.side.link title="Currency Conversion" href="{{ route('currency-converter') }}" /> --}}

        @can('leave_approvers.view')
            <x-nav.side.link title="Approvers" href="{{ route('leave.approvers') }}" />
        @endcan

        @can('leave_periods.view')
            <x-nav.side.link title="Leave Period" href="{{ route('leave.periods.view') }}" />
        @endcan
        @can('holidays.view')
            <x-nav.side.link title="Holidays" href="{{ route('holidays') }}" />
        @endcan
        @can('leave_types.view')
            <x-nav.side.link title="Leave Type" href="{{ route('leave.types.view') }}" />
        @endcan

        <x-nav.side.link title="Salary Rules" href="{{ route('payroll.salary-rules') }}" />
        @can('advances.view')
            <x-nav.side.link title="Salary Advance Setting" href="{{ route('advance-setting.edit') }}" />
        @endcan
        @can('taxes.view')
            <x-nav.side.link title="Tax" href="{{ route('taxes.index') }}" />
        @endcan

        {{-- @can('approval_workflows.view')
            <x-nav.side.link title="Approval Workflows" href="{{ route('approval-workflows.index') }}" />
  @endcan --}}

        @can('bank_accounts.view')
            <x-nav.side.link title="Bank Accounts" href="{{ route('bank-accounts.index') }}" />
        @endcan
        {{-- TODO::Change currency permissions --}}
        @can('bank_accounts.view')
            <x-nav.side.link title="Currencies" href="{{ route('currency.index') }}" />
        @endcan

    @endcanany

    {{-- <x-nav.side.link title="Transaction Categories" href="{{ route('transaction-categories.index') }}" /> --}}
</x-nav.side.menu>
