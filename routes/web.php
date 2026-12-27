<?php

use App\Http\Controllers\Accounts\DownloadBalanceSheetExcelController;
use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\Notifications;
use App\Http\Controllers\Payroll\DownloadP10ExcelController;
use App\Http\Controllers\Payroll\DownloadPayrollExcelController;
use App\Http\Controllers\Payroll\ExportSalaryP9;
use App\Http\Controllers\Payroll\ExportSalaryPayslip;
use App\Http\Controllers\Supplier\ExportSuppliers;
use App\Http\Controllers\TestController;
use App\Livewire\Account\EditProfile;
use App\Livewire\Account\UpdateProfile;
use App\Livewire\AccountCharges\AccountCharges;
use App\Livewire\AccountCharges\EditAccountCharge;
use App\Livewire\AccountCharges\ViewAccountCharge;
use App\Livewire\Accounts\Account;
use App\Livewire\Accounts\EditAccount;
use App\Livewire\Accounts\EditOtherIncome;
use App\Livewire\Accounts\ListOtherIncomes;
use App\Livewire\Accounts\ShowAccount;
use App\Livewire\Accounts\ViewOtherIncome;
use App\Livewire\AccountType;
use App\Livewire\ApprovalWorkflow\ApprovalWorkflows;
use App\Livewire\ApprovalWorkflow\EditApprovalWorkflow;
use App\Livewire\ApprovalWorkflow\ViewApprovalWorkflow;
use App\Livewire\Asset\AssetAssigneList;
use App\Livewire\Asset\AssetList;
use App\Livewire\Asset\CreateAsset;
use App\Livewire\Asset\CreateAssetAssigne;
use App\Livewire\Asset\EditAsset;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Auth\SignIn;
use App\Livewire\BankAccount\BankAccount;
use App\Livewire\Banking\EditBankAccountTransfer;
use App\Livewire\Banking\EditCheque;
use App\Livewire\Banking\ListBankAccounts;
use App\Livewire\Banking\ListBankAccountTransfers;
use App\Livewire\Banking\ListCheques;
use App\Livewire\Banking\ListPaymentVouchers;
use App\Livewire\Banking\ListPayrollPayments;
use App\Livewire\Banking\ShowCheque;
use App\Livewire\Banking\ViewSalaryPayrollPayment;
use App\Livewire\BankReconciliation\BankReconciliations;
use App\Livewire\BankReconciliation\EditBankReconciliation;
use App\Livewire\BankReconciliation\ViewBankReconciliation;
use App\Livewire\Banks\Banks;
use App\Livewire\Banks\EditBank;
use App\Livewire\Banks\ViewBank;
use App\Livewire\Bills\Bills;
use App\Livewire\Bills\EditBill;
use App\Livewire\Budgets\Budget;
use App\Livewire\Budgets\BudgetForDirectors;
use App\Livewire\Budgets\BudgetForProcurement;
use App\Livewire\Budgets\EditBudget;
use App\Livewire\Budgets\ViewBudget;
use App\Livewire\Budgets\ViewBudgetForDirectors;
use App\Livewire\Budgets\ViewBudgetForProcurement;
use App\Livewire\Client\Clients;
use App\Livewire\Client\CreateClient;
use App\Livewire\Client\EditClient;
use App\Livewire\Client\ViewClient;
use App\Livewire\CreateAccountType;
use App\Livewire\CreditNotes\CreditNote;
use App\Livewire\CreditNotes\EditCreditNote;
use App\Livewire\CreditNotes\ViewCreditNote;
use App\Livewire\Currency\Currencies;
use App\Livewire\Currency\EditCurrencies;
use App\Livewire\Dashboard\CeoDashboard;
use App\Livewire\Dashboard\ViewDashboard;
use App\Livewire\DebitNotes\DebitNote;
use App\Livewire\DebitNotes\EditDebitNote;
use App\Livewire\DebitNotes\ViewDebitNote;
use App\Livewire\Department\CreateDepartment;
use App\Livewire\Department\Department;
use App\Livewire\Department\EditDepartment;
use App\Livewire\Designation\EditDesignation;
use App\Livewire\Designation\ViewDesignation;
use App\Livewire\Director\BoardMembers;
use App\Livewire\Director\EditBoardMember;
use App\Livewire\Director\EditMinute;
use App\Livewire\Director\EditSchedule;
use App\Livewire\Director\ListMinutes;
use App\Livewire\Director\ListSchedules;
use App\Livewire\Director\ShowMinute;
use App\Livewire\Director\ShowSchedule;
use App\Livewire\Donor\CreateDonor;
use App\Livewire\Donor\DonorList;
use App\Livewire\Donor\EditDonor;
use App\Livewire\EditAccountType;
use App\Livewire\EditIncomeTax;
use App\Livewire\EditLeave;
use App\Livewire\Employees\CreateEmployeeLeave;
use App\Livewire\Employees\CreateLeave;
use App\Livewire\Employees\EditDisabled;
use App\Livewire\Employees\EditEmployee;
use App\Livewire\Employees\EditHoliday;
use App\Livewire\Employees\EmployeeEditLeave;
use App\Livewire\Employees\EmployeeLeave;
use App\Livewire\Employees\EmployeePayrollSettings;
use App\Livewire\Employees\Holiday;
use App\Livewire\Employees\HrDashboard;
use App\Livewire\Employees\Leave\EditLeaveApprover;
use App\Livewire\Employees\Leave\EditLeavePeriod;
use App\Livewire\Employees\Leave\EditLeaveType;
use App\Livewire\Employees\Leave\FinalLevelApproval;
use App\Livewire\Employees\Leave\FinalLevelLeaveView;
use App\Livewire\Employees\Leave\FirstLevelApproval;
use App\Livewire\Employees\Leave\FirstLevelLeaveView;
use App\Livewire\Employees\Leave\ListEntitlements;
use App\Livewire\Employees\Leave\ListLeaveApprovers;
use App\Livewire\Employees\Leave\ListLeavePeriods;
use App\Livewire\Employees\Leave\ListRequests;
use App\Livewire\Employees\Leave\ManageLeave;
use App\Livewire\Employees\Leave\ViewLeaveRequest;
use App\Livewire\Employees\Leaves;
use App\Livewire\Employees\ListDisabled;
use App\Livewire\Employees\Payroll\ListP9Forms;
use App\Livewire\Employees\Payroll\ViewP9Form;
use App\Livewire\Employees\Profile;
use App\Livewire\Employees\Reports\EmployeeInformation;
use App\Livewire\Employees\Reports\Leaves as LeaveReport;
use App\Livewire\Employees\Reports\Salaries;
use App\Livewire\Employees\Reports\SalaryAdvanceReport;
use App\Livewire\Employees\SalaryAdvance\FinalLevelApproval as SalaryAdvanceFinal;
use App\Livewire\Employees\SalaryAdvance\FirstLevelApproval as SalaryAdvanceFirst;
use App\Livewire\Employees\SalaryAdvance\ListSalaryAdvances;
use App\Livewire\Employees\SalaryAdvance\SalaryAdvanceRequest;
use App\Livewire\Employees\SalaryAdvance\ViewFinalLevelAdvance;
use App\Livewire\Employees\SalaryAdvance\ViewFirstLevelAdvance;
use App\Livewire\Employees\SaveEmployee;
use App\Livewire\Employees\Settings\EditGender;
use App\Livewire\Employees\Settings\EditMaritalStatus;
use App\Livewire\Employees\Settings\EditPayrollYear;
use App\Livewire\Employees\Settings\EditPositionLevel;
use App\Livewire\Employees\Settings\EditTypeOfEmployeement;
use App\Livewire\Employees\Settings\Gender;
use App\Livewire\Employees\Settings\ListNhifSettings;
use App\Livewire\Employees\Settings\MaritalStatus;
use App\Livewire\Employees\Settings\PayrollYears;
use App\Livewire\Employees\Settings\PositionLevel;
use App\Livewire\Employees\Settings\SalaryAdvanceSetting;
use App\Livewire\Employees\Settings\TypeOfEmployeement;
use App\Livewire\Employees\StoreHoliday;
use App\Livewire\Employees\ViewEmployees;
use App\Livewire\ExpensePayments\EditExpensePayment;
use App\Livewire\ExpensePayments\ExpensePayments;
use App\Livewire\ExpensePayments\ViewExpensePayment;
use App\Livewire\Expenses\EditExpense;
use App\Livewire\Expenses\Expenses;
use App\Livewire\Expenses\ViewExpense;
use App\Livewire\FinancialPeriod\EditFinancialPeriod;
use App\Livewire\FinancialPeriod\FinancialPeriods;
use App\Livewire\FinancialPeriod\ViewFinancialPeriod;
use App\Livewire\FinancialReports\DonorReports;
use App\Livewire\FinancialReports\Donors\ShowDonorProject;
use App\Livewire\FinancialReports\Donors\ShowDonorSubProject;
use App\Livewire\FinancialReports\ListPartnerReports;
use App\Livewire\FinancialReports\ViewBalanceSheet;
use App\Livewire\FinancialReports\ViewCashFlowStatement;
use App\Livewire\FinancialReports\ViewDonorAccount;
use App\Livewire\FinancialReports\ViewIncomeStatement;
use App\Livewire\FinancialReports\ViewPartnerAccount;
use App\Livewire\FinancialReports\ViewProfitAndLossStatement;
use App\Livewire\FinancialReports\ViewProjectReports;
use App\Livewire\FinancialReports\ViewTrialBalance;
use App\Livewire\Grants\EditGrant;
use App\Livewire\Grants\Grant;
use App\Livewire\Grants\ViewGrant;
use App\Livewire\Invoices\EditInvoice;
use App\Livewire\Invoices\Invoice;
use App\Livewire\Invoices\ViewInvoice;
use App\Livewire\Issues\CreateIssue;
use App\Livewire\Issues\EditIssue;
use App\Livewire\Issues\IssueList;
use App\Livewire\Knowledgebase\Appraisals\EditAppraisalTemplate;
use App\Livewire\Knowledgebase\Appraisals\ListAppraisalSummaries;
use App\Livewire\Knowledgebase\Appraisals\ListEmployeeAppraisals;
use App\Livewire\Knowledgebase\Appraisals\ListSupervisorAppraisals;
use App\Livewire\Knowledgebase\AppraisalSummary;
use App\Livewire\Knowledgebase\EditKnowledgebaseCategory;
use App\Livewire\Knowledgebase\EditKnowledgebasePublication;
use App\Livewire\Knowledgebase\EditPolicy;
use App\Livewire\Knowledgebase\EditStaffEvaluation;
use App\Livewire\Knowledgebase\ListKnowledgebaseCategories;
use App\Livewire\Knowledgebase\ListKnowledgebasePublications;
use App\Livewire\Knowledgebase\ListPolicies;
use App\Livewire\Knowledgebase\ListStaffEvaluations;
use App\Livewire\Knowledgebase\ShowAppraisal;
use App\Livewire\Knowledgebase\ShowPolicy;
use App\Livewire\Knowledgebase\SupervisorAppraisal;
use App\Livewire\Leave\EditEntitlement;
use App\Livewire\LeaveApproval;
use App\Livewire\ListIncomeTax;
use App\Livewire\ListLeaveTypes;
use App\Livewire\ManualJournals\EditManualJournal;
use App\Livewire\ManualJournals\ManualJournal;
use App\Livewire\ManualJournals\ViewManualJournal;
use App\Livewire\Milestone\CreateMilestone;
use App\Livewire\Milestone\EditMilestone;
use App\Livewire\Milestone\MilestoneList;
use App\Livewire\Notification\ShowNotification;
use App\Livewire\Partner\CreateCountry;
use App\Livewire\Partner\CreateNode;
use App\Livewire\Partner\CreatePartner;
use App\Livewire\Partner\EditCountry;
use App\Livewire\Partner\EditNode;
use App\Livewire\Partner\EditPartner;
use App\Livewire\Partner\EditPartnerRegion;
use App\Livewire\Partner\PartnerList;
use App\Livewire\Partner\PartnerRegionsList;
use App\Livewire\Payee\EditPayee;
use App\Livewire\Payee\PayeeList;
use App\Livewire\Payments\CreatePayment;
use App\Livewire\Payments\EditPayment;
use App\Livewire\Payments\Payment;
use App\Livewire\Payroll\CurrencyConverter;
use App\Livewire\Payroll\EditEmployeeSalaryRules;
use App\Livewire\Payroll\EditNhif;
use App\Livewire\Payroll\EditNhifSalaryRule;
use App\Livewire\Payroll\EditNssf;
use App\Livewire\Payroll\EditNssfSalaryRule;
use App\Livewire\Payroll\EditPayeSalaryRule;
use App\Livewire\Payroll\EditSalaryPayroll;
use App\Livewire\Payroll\EditSalaryRule;
use App\Livewire\Payroll\EditSalaryStructure;
use App\Livewire\Payroll\ListAllEmployeesP9s;
use App\Livewire\Payroll\ListEmployeeP9s;
use App\Livewire\Payroll\ListEmployeePayslips;
use App\Livewire\Payroll\ListPayrolls;
use App\Livewire\Payroll\ListSalaryPayrolls;
use App\Livewire\Payroll\ListSalaryRules;
use App\Livewire\Payroll\ListSalaryStructures;
use App\Livewire\Payroll\Payroll;
use App\Livewire\Payroll\PayrollDataExport;
use App\Livewire\Payroll\Settings\BankSettings;
use App\Livewire\Payroll\ViewSalaryPayroll;
use App\Livewire\Procurement\EditImprest;
use App\Livewire\Projects\Chat;
use App\Livewire\Projects\CreateProject;
use App\Livewire\Projects\EditProject;
use App\Livewire\Projects\HomeProjects;
use App\Livewire\Projects\PartnerCreateMilestone;
use App\Livewire\Projects\PartnerCreateTask;
use App\Livewire\Projects\PartnerDiscuss;
use App\Livewire\Projects\PartnerEditMilestone;
use App\Livewire\Projects\PartnerEditTask;
use App\Livewire\Projects\PartnerMilestoneList;
use App\Livewire\Projects\PartnerProjectDashboard;
use App\Livewire\Projects\PartnerProjectList;
use App\Livewire\Projects\PartnerTaskList;
use App\Livewire\Projects\ProjectBudgetList;
use App\Livewire\Projects\ProjectCreateBudget;
use App\Livewire\Projects\ProjectEditBudget;
use App\Livewire\Projects\ProjectList;
//###########################################################
use App\Livewire\Projects\ProjectViewBudget;
use App\Livewire\Projects\TaskList as ProjectsTaskList;
use App\Livewire\Projects\ViewProject;
use App\Livewire\Proposals\EditProposal;
use App\Livewire\Proposals\EditProposalTemplate;
use App\Livewire\Proposals\ListPartnerProposal;
use App\Livewire\Proposals\ListProposals;
use App\Livewire\Proposals\ListProposalTemplates;
use App\Livewire\Proposals\ShowProposal;
use App\Livewire\Proposals\ShowProposalTemplate;
use App\Livewire\PurchaseOrders\EditPurchaseOrder;
use App\Livewire\PurchaseOrders\PurchaseOrder;
use App\Livewire\PurchaseOrders\PurchaseOrderForAccounts;
use App\Livewire\PurchaseOrders\PurchaseOrderForDirectors;
use App\Livewire\PurchaseOrders\ViewPurchaseOrder;
use App\Livewire\PurchaseOrders\ViewPurchaseOrderForAccounts;
use App\Livewire\PurchaseOrders\ViewPurchaseOrderForDirectors;
use App\Livewire\Refunds\EditRefund;
use App\Livewire\Refunds\Refunds;
use App\Livewire\Refunds\ViewRefund;
use App\Livewire\Reports\AssetReport;
use App\Livewire\Reports\BudgetReport;
use App\Livewire\Reports\MilestoneReport;
use App\Livewire\Reports\PartnerAssetReport;
use App\Livewire\Reports\PartnerBudgetReport;
use App\Livewire\Reports\PartnerMilestoneReport;
use App\Livewire\Reports\PartnerProjectReport;
use App\Livewire\Reports\PartnerTaskReport;
use App\Livewire\Reports\ProjectReport;
use App\Livewire\Reports\TaskReport;
use App\Livewire\Reports\TimesheetReport;
use App\Livewire\Reports\ViewTimesheetTaskReport;
use App\Livewire\Requisitions\Accounts\ListTravelRequisitions as ListAccountsTravelRequisitions;
use App\Livewire\Requisitions\Accounts\ShowRequisition as ShowTravelRequisition;
//###########################################################

// ###########################################################
use App\Livewire\Requisitions\Director\ListTravelRequisitions as ListDirectorTravelRequisitions;
use App\Livewire\Requisitions\Director\ShowRequisition;
use App\Livewire\Requisitions\EditRequisition;
use App\Livewire\Requisitions\EditTravelRequisition;
use App\Livewire\Requisitions\ListTravelRequisitions;
use App\Livewire\Requisitions\Requisition;
use App\Livewire\Requisitions\RequisitionForDirectors;
use App\Livewire\Requisitions\RequisitionsForAccounts;
use App\Livewire\Requisitions\ViewRequisition;
use App\Livewire\Requisitions\ViewRequisitionForAccounts;
use App\Livewire\Requisitions\ViewRequisitionForDirectors;
use App\Livewire\Requisitions\ViewTravelRequisition;
use App\Livewire\Settings\Auth\EditRole;
use App\Livewire\Settings\Auth\ListRoles;
use App\Livewire\Settings\CreateGeneralSettings;
use App\Livewire\Settings\EditGeneralSettings;
use App\Livewire\Settings\GeneralSettingsList;
use App\Livewire\Settings\Leave\Entitlement;
use App\Livewire\Settings\Leave\LeavePeriod;
use App\Livewire\Settings\Leave\LeaveType;
use App\Livewire\Settings\LogoSettings;
use App\Livewire\Settings\Shared\IdAutoGeneration;
use App\Livewire\Shared\EditCurrencyConversionRate;
use App\Livewire\Shared\EditDiscussion;
use App\Livewire\Shared\EditModelBudget;
use App\Livewire\Shared\EditSystemCode;
use App\Livewire\Shared\EditThematicArea;
use App\Livewire\Shared\ListCurrencyConversionRates;
use App\Livewire\Shared\ListSystemCodes;
use App\Livewire\Shared\ListThematicAreas;
use App\Livewire\Supplier\EditSupplier;
use App\Livewire\Supplier\Suppliers;
// #############################################################
use App\Livewire\Supplier\ViewSupplier;
use App\Livewire\Task\CreateTask;
use App\Livewire\Task\EditTask;
use App\Livewire\Taxes\EditTax;
use App\Livewire\Taxes\Tax;
use App\Livewire\Timesheet\Timesheet;
use App\Livewire\Timesheet\TimesheetApprovalList;
use App\Livewire\Timesheet\ViewTimesheetTask;
use App\Livewire\TransactionCategory\CreateTransactionCategory;
use App\Livewire\TransactionCategory\EditTransactionCategory;
use App\Livewire\TransactionCategory\TransactionCategory;
use App\Livewire\Transactions\ViewTransactions;
// #############################################################

use App\Livewire\Travel\CreateTravel;
use App\Livewire\Travel\EditTravel;
use App\Livewire\Travel\ShowTravel;
use App\Livewire\Travel\TravelApprovalList;
use App\Livewire\Travel\TravelList;
use App\Livewire\WithholdingCertificates\EditWithholdingCertificate;
use App\Livewire\WithholdingCertificates\ViewWithholdingCertificate;
use App\Livewire\WithholdingCertificates\WithholdingCertificate;
use App\Models\User;
use App\Notifications\AppraisalCompleted;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Livewire\Lms\LmsManager;
use App\Livewire\Lms\EditCourse;

// #############################################################

//##############################################################
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // User::findOrFail(auth()->user()->id)->notify(new AppraisalCompleted);
    if (Auth::check()) {
        return redirect()->route('account.profile');
    }

    return redirect()->route('login');
})->name('home');

Route::get('/_theme/components', function () {
    return view('theme.components');
});

Route::group(['prefix' => '/auth'], function () {
    Route::get('/sign-in', SignIn::class)->name('login');
    Route::post('/logout', [AuthenticationController::class, 'destroy'])->name('auth.logout');

    Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
    Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
});

Route::middleware('auth')->prefix('/account')->group(function () {
    Route::get('/profile', EditProfile::class)->name('account.profile');
    Route::get('/profile/edit', UpdateProfile::class)->name('account.update-profile');
});

Route::middleware('auth')->prefix('/notifications')->group(function () {
    Route::get('/notifications/{id}/show', ShowNotification::class)->name('notification.show');
});

Route::middleware('auth')->prefix('/partner')->group(function () {
    Route::get('/regions', PartnerRegionsList::class)->name('partner.regions');
    Route::get('/list', PartnerList::class)->name('partner.list');
    Route::get('/regions/create-node', CreateNode::class)->name('partner.create-node');
    Route::get('/regions/create-country', CreateCountry::class)->name('partner.create-country');
    Route::get('/regions/edit/{id}', EditPartnerRegion::class)->name('partner.edit-partner-regions');
    Route::get('/regions/create-node/edit/{id}', EditNode::class)->name('partner.edit-node');
    Route::get('/regions/create-country/edit/{id}', EditCountry::class)->name('partner.edit-country');

    Route::get('/list/create', CreatePartner::class)->name('partner.create');
    Route::get('/list/edit/{id}', EditPartner::class)->name('partner.edit');

    // partner side
    // projects
    Route::get('/projects/dashboard', PartnerProjectDashboard::class)->name('partner.project-dashboard');
    Route::get('/projects/list', PartnerProjectList::class)->name('partner.projects-list');
    Route::get('/discuss', PartnerDiscuss::class)->name('partner.discuss');
    Route::get('/milestones/{id}', PartnerMilestoneList::class)->name('partner.milestone');
    Route::get('/milestones/create/{id}', PartnerCreateMilestone::class)->name('partner.milestone-create');
    Route::get('/milestones/edit/{projectId}/{id}', PartnerEditMilestone::class)->name('partner.milestone-edit');

    Route::get('/tasks/{id}', PartnerTaskList::class)->name('partner.task-list');
    Route::get('/tasks/create/{id}', PartnerCreateTask::class)->name('partner.create-task');
    Route::get('/tasks/edit/{projectId}/{taskId}', PartnerEditTask::class)->name('partner.edit-task');

    // reports
    Route::get('/reports/projects', PartnerProjectReport::class)->name('partner.project-reports');
    Route::get('reports/assets', PartnerAssetReport::class)->name('partner.asset-report');
    Route::get('/reports/tasks', PartnerTaskReport::class)->name('partner.task-report');
    Route::get('reports/budget', PartnerBudgetReport::class)->name('partner.budget-report');
    Route::get('reports/milestone', PartnerMilestoneReport::class)->name('partner.milestone-report');
});

Route::middleware('auth')->prefix('/donor')->group(function () {
    Route::get('/list', DonorList::class)->name('donor.list');
    Route::get('/list/create', CreateDonor::class)->name('donor.create');
    Route::get('/list/edit/{id}', EditDonor::class)->name('donor.edit');
});

Route::middleware('auth')->prefix('/notifications')->group(function () {
    Route::post('notifications/clear', [Notifications::class, 'clear'])->name('notifications.clear');
});

Route::middleware('auth')->prefix('/settings')->group(function () {
    Route::get('/general', GeneralSettingsList::class)->name('general-settings.list');
    Route::get('/general/create', CreateGeneralSettings::class)->name('general-settings.create');
    Route::get('/general/edit/{id}', EditGeneralSettings::class)->name('general-settings.edit');

    Route::get('/logo', LogoSettings::class)->name('logo-settings');

    Route::prefix('/currencies')->group(function () {
        Route::get('/list', Currencies::class)->name('currency.index');
        Route::get('/edit/{id?}', EditCurrencies::class)->name('currency.edit');
        // Route::get('/view/{id}', ViewBankReconciliation::class)->name('reconciliation.view');
    });
});

Route::middleware('auth')->prefix('/travel')->group(function () {
    Route::get('/list', TravelList::class)->name('travel.list');
    Route::get('/list/create', CreateTravel::class)->name('travel.create');
    Route::get('/list/edit/{id}', EditTravel::class)->name('travel.edit');

    Route::get('/show/{id}', ShowTravel::class)->name('travel.show');

    Route::get('/approval/list', TravelApprovalList::class)->name('travel-approval.list');
});

Route::middleware('auth')->prefix('/knowledgebase')->group(function () {
    Route::get('/categories', ListKnowledgebaseCategories::class)->name('knowledgebase.categories');
    Route::get('/categories/edit/{category_id?}', EditKnowledgebaseCategory::class)->name('knowledgebase.categories.edit');

    Route::get('/publications', ListKnowledgebasePublications::class)->name('knowledgebase.publications');
    Route::get('/publications/edit/{publication_id?}', EditKnowledgebasePublication::class)->name('knowledgebase.publications.edit');

    Route::get('/policies', ListPolicies::class)->name('knowledgebase.policies');
    Route::get('/policies/edit/{policy_id?}', EditPolicy::class)->name('knowledgebase.policies.edit');

    Route::get('/show/{policy_id}', ShowPolicy::class)->name('knowledgebase.policies.show');

    Route::get('/appraisals', ListStaffEvaluations::class)->name('knowledgebase.staff-evaluations.index');
    Route::get('/employee-appraisals', ListEmployeeAppraisals::class)->name('appraisals.employee-appraisals.list');
    Route::get('/supervisor-appraisals', ListSupervisorAppraisals::class)->name('appraisals.supervisor-appraisals.list');
    Route::get('/appraisals/summaries', ListAppraisalSummaries::class)->name('appraisals.summaries.list');
    Route::get('/appraisals/edit/{appraisal_id?}', EditStaffEvaluation::class)->name('knowledgebase.staff-evaluation.edit');
    Route::get('/appraisals/template/edit/{template_id?}', EditAppraisalTemplate::class)->name('knowledgebase.appraisal-template.edit');
    Route::get('/appraisals/supervisor/edit/{appraisal_id?}', SupervisorAppraisal::class)->name('knowledgebase.supervisor.edit');

    Route::get('/appraisals/summary/{appraisal_id?}', AppraisalSummary::class)->name('knowledgebase.summary.edit');
    Route::get('/appraisal/view/{appraisal_id}', ShowAppraisal::class, '__invoke__')->name('appraisal.show');
});

Route::middleware('auth')->prefix('/asset')->group(function () {
    Route::get('/list', AssetList::class)->name('asset.list');
    Route::get('/list/create', CreateAsset::class)->name('asset.create');
    Route::get('/list/edit/{id}', EditAsset::class)->name('asset.edit');

    Route::get('/assigne/list', AssetAssigneList::class)->name('asset.assigne-list');
    Route::get('/assigne/create', CreateAssetAssigne::class)->name('asset.assigne-create');
});

Route::middleware('auth')->prefix('/project')->group(function () {
    // project
    Route::get('/home', HomeProjects::class)->name('project.home');
    Route::get('/list', ProjectList::class)->name('project.list');
    Route::get('/list/create', CreateProject::class)->name('project.create');
    Route::get('/list/edit/{id}', EditProject::class)->name('project.edit');
    Route::get('/list/view/{id}', ViewProject::class)->name('project.view');

    // Task
    // Route::get('/tasks/{id}', TaskList::class)->name('project.tasks');
    Route::get('/tasks/create/{id}', CreateTask::class)->name('project.tasks-create');
    Route::get('/tasks/edit/{projectId}/{taskId}', EditTask::class)->name('project.task-edit');

    // Issues
    Route::get('/issues', IssueList::class)->name('project.issues');
    Route::get('/issues/create/{id?}', CreateIssue::class)->name('project.issues-create');
    Route::get('/issues/edit/{id}', EditIssue::class)->name('project.issues-edit');

    // Milestone
    Route::get('/milestones/{id}', MilestoneList::class)->name('project.milestones');
    Route::get('/milestone/create/{id}', CreateMilestone::class)->name('project.milestones-create');
    Route::get('/milestones/edit/{projectId}/{id}', EditMilestone::class)->name('project.milestones-edit');

    // report
    Route::get('/pdf', [TestController::class, 'exportPdf']);

    // chat
    Route::get('/chat', Chat::class)->name('project.chat');

    // timesheet
    Route::get('/timesheet', Timesheet::class)->name('project.timesheet');
    Route::get('/timesheet/tasks', ViewTimesheetTask::class)->name('project.timesheet.tasks');
    Route::get('/timesheet/approval', TimesheetApprovalList::class)->name('project.timesheet-approvals');

    // project budget
    Route::get('/budget/list', ProjectBudgetList::class)->name('project.budget');
    Route::get('/budget/create', ProjectCreateBudget::class)->name('project.budget-create');
    Route::get('/budget/edit/{id}', ProjectEditBudget::class)->name('project.budget-edit');
    Route::get('/budget/view/{id}', ProjectViewBudget::class)->name('project.budget-view');

    // task
    Route::get('/tasks/list/{id}', ProjectsTaskList::class)->name('project.tasks.list');
});

Route::middleware('auth')->prefix('/report')->group(function () {

    // Project
    Route::get('/project/list', ProjectReport::class)->name('report.project');
    // Task
    Route::get('/task/list', TaskReport::class)->name('report.tasks');
    // Timesheet
    Route::get('/timesheet', TimesheetReport::class)->name('report.timesheet');
    Route::get('/timesheet/tasks/{id?}/{user_id?}', ViewTimesheetTaskReport::class)->name('report.timesheet.tasks');
    // Budget
    Route::get('/budget/list', BudgetReport::class)->name('report.budget');
    // Asset
    Route::get('/asset/list', AssetReport::class)->name('report.asset');
    // Milestone
    Route::get('/milestone/list', MilestoneReport::class)->name('report.milestone');
});

Route::middleware('auth')->prefix('/proposals')->group(function () {
    Route::get('/', ListProposals::class)->name('proposals');
    Route::get('/show/{proposal_id}', ShowProposal::class)->name('proposals.show');

    Route::prefix('templates')->group(function () {
        Route::get('/', ListProposalTemplates::class)->name('proposals.templates');
        Route::get('edit/{template_id?}', EditProposalTemplate::class)->name('proposals.templates.edit');
        Route::get('show/{template}', ShowProposalTemplate::class)->name('proposals.templates.show');
    });
});

Route::middleware(['auth', 'can:do-partner-actions'])->prefix('/partners')->group(function () {
    Route::prefix('/proposals')->group(function () {
        Route::get('/', ListPartnerProposal::class)->name('partners.proposals');
        Route::get('edit/{proposal_id?}', EditProposal::class)->name('partners.proposals.edit');
        Route::get('{proposal}/budget/print', [EditProposal::class, 'printBudget'])->name('partners.proposals.budget.print');
    });
});

Route::middleware('auth')->get('discussions/{discussion}', EditDiscussion::class)->name('discussions');
Route::middleware('auth')->get('model_budgets/{budget}', EditModelBudget::class)->name('model_budgets.edit');

Route::middleware('auth')->prefix('/settings')->group(function () {
    Route::get('roles', ListRoles::class)->name('settings.roles');
    Route::get('roles/edit/{role_id?}', EditRole::class)->name('settings.roles.edit');
});

Route::middleware('auth')->prefix('/thematic-areas')->group(function () {
    Route::get('/', ListThematicAreas::class)
        ->name('thematic-areas');
    Route::get('/edit/{thematic_area_id?}', EditThematicArea::class)
        ->name('thematic-areas.edit');
});
// Start of Employee Route

Route::middleware('auth')->prefix('/employees')->group(function () {
    Route::get('/list-disabled', ListDisabled::class)->name('disabled-employees.index');
    Route::get('/view-employees', ViewEmployees::class)->name('employees.view-employees');
    Route::get('all/employee/store/{id?}', SaveEmployee::class, '__invoke__')->middleware('auth')->name('all/employee/store');
    Route::get('/holiday/edit/{id?}', StoreHoliday::class, '__invoke')->middleware('auth')->name('holiday-form');
    Route::get('all/employee/save-file', SaveEmployee::class)->middleware('auth')->name('all/employee/save-file');
    Route::get('all/employee/view/edit/{id}', EditEmployee::class)->middleware('auth')->name('all/employee/view/edit');
    Route::get('/disable/{id}', EditDisabled::class)->middleware('auth')->name('disabled.edit');
    Route::get('all/employee/view/profile/{rec_id}', Profile::class)->middleware('auth')->name('all/employee/view/profile');
    Route::get('/holidays', [Holiday::class, '__invoke'])->name('holidays');
    Route::get('/holiday/edit/{id}', EditHoliday::class)->middleware('auth')->name('holiday.edit');
    Route::post('form/holidays/save', [StoreHoliday::class, 'saveRecord'])->middleware('auth')->name('form/holidays/save');
    Route::get('/admin-leaves', [Leaves::class, '__invoke'])->middleware('auth')->name('admin.leaves');
    Route::get('/new-leave-page', [CreateLeave::class, '__invoke'])->middleware('auth')->name('new-leave-page');
    Route::post('form/leaves/save', [Leaves::class, 'saveRecord'])->middleware('auth')->name('form/leaves/save');
    Route::get('/gender', [Gender::class, '__invoke'])->middleware('auth')->name('gender.list');
    Route::get('/marital-status', [MaritalStatus::class, '__invoke'])->middleware('auth')->name('marital-status.list');
    Route::get('/marital-status/edit/{id?}', [EditMaritalStatus::class, '__invoke'])->middleware('auth')->name('marital-status.edit');
    Route::get('/type-of-employeement', [TypeOfEmployeement::class, '__invoke'])->middleware('auth')->name('type-of-employeement.list');
    Route::get('/type-of-employment/edit/{id?}', [EditTypeOfEmployeement::class, '__invoke'])->middleware('auth')->name('type-of-employment.edit');
    Route::get('/gender/edit/{id?}', [EditGender::class, '__invoke'])->middleware('auth')->name('gender.edit');
    Route::get('/position-level', [PositionLevel::class, '__invoke'])->middleware('auth')->name('position-level.list');
    Route::get('/position-level/edit/{id?}', [EditPositionLevel::class, '__invoke'])->middleware('auth')->name('position-level.edit');

    //Employee Payroll Settings
    Route::get('/payroll-settings', EmployeePayrollSettings::class)->middleware('auth')->name('payroll-settings');
})->middleware('auth');

Route::middleware('auth')->prefix('employee-reports')->group(function () {
    Route::get('/information', EmployeeInformation::class)->middleware('auth')->name('employee-information.view');
    Route::get('/salaries', Salaries::class)->middleware('auth')->name('salaries.report');
    Route::get('/leaves', LeaveReport::class)->middleware('auth')->name('leaves.report');
    Route::get('/advances', SalaryAdvanceReport::class)->middleware('auth')->name('salary-advances.report');
})->middleware('auth');

Route::middleware('auth')->prefix('/employees')->group(function () {
    Route::get('/employee-leaves', [EmployeeLeave::class, '__invoke'])->middleware('auth')->name('employee.leaves');
});

Route::middleware('auth')->prefix('/settings')->group(function () {
    Route::get('/leave/approver/{id?}', [LeaveApproval::class, '__invoke'])->middleware('auth')->name('leave.approver');
    Route::get('/leave/approver/edit/{id?}', [EditLeaveApprover::class, '__invoke'])->middleware('auth')->name('edit.leave.approver');
    Route::get('/leave/types', [LeaveType::class, '__invoke'])->middleware('auth')->name('leave.types');
    Route::get('/leave/period', [LeavePeriod::class, '__invoke'])->middleware('auth')->name('leave.period');
    Route::get('/leave/entitlement/{id?}', [Entitlement::class, '__invoke'])->middleware('auth')->name('leave.entitlement');
    Route::get('/leave/edit-entitlement/{id?}', [EditEntitlement::class, '__invoke'])->middleware('auth')->name('leave.entitlement.edit');
});

Route::middleware('auth')->prefix('/leave-approvals')->group(function () {
    Route::get('/first', [FirstLevelApproval::class, '__invoke'])->middleware('auth')->name('leave.first-approval');
    Route::get('/first/{id}', [FirstLevelLeaveView::class, '__invoke'])->middleware('auth')->name('leave.first-approval.view');
    Route::get('/final', [FinalLevelApproval::class, '__invoke'])->middleware('auth')->name('leave.final-approval');
    Route::get('/final/{id}', [FinalLevelLeaveView::class, '__invoke'])->middleware('auth')->name('leave.final-approval.view');
});

Route::middleware('auth')->prefix('/leaves')->group(function () {
    Route::get('/manage', [ManageLeave::class, '__invoke'])->middleware('auth')->name('leave.manage');
    Route::get('/approvers', [ListLeaveApprovers::class, '__invoke'])->middleware('auth')->name('leave.approvers');
    Route::get('/leave-types', [ListLeaveTypes::class, '__invoke'])->middleware('auth')->name('leave.types.view');
    Route::get('/leave-periods', [ListLeavePeriods::class, '__invoke'])->middleware('auth')->name('leave.periods.view');
    Route::get('/leave-entitlements', [ListEntitlements::class, '__invoke'])->middleware('auth')->name('leave.entitlements.view');
    Route::get('/leave-requests', [ListRequests::class, '__invoke'])->middleware('auth')->name('leave.requests.view');
    Route::get('/leave-type/{id?}', [EditLeaveType::class, '__invoke'])->middleware('auth')->name('leave.type.edit');
    Route::get('/leave-period/{id?}', [EditLeavePeriod::class, '__invoke'])->middleware('auth')->name('leave.period.edit');
    Route::get('/leave-request/{id}', [ViewLeaveRequest::class, '__invoke'])->middleware('auth')->name('leave.request.view');
    Route::get('/leave-approver/{id}', [EditLeaveApprover::class, '__invoke'])->middleware('auth')->name('leave.approver.edit');
});
// End Employee Route

Route::middleware('auth')->prefix('/salary-advance')->group(
    function () {
        Route::get('/request/{id?}', [SalaryAdvanceRequest::class, '__invoke'])->middleware('auth')->name('salary-advance.view');
        Route::get('/list', [ListSalaryAdvances::class, '__invoke'])->middleware('auth')->name('salary-advances.list');
        Route::get('/first', [SalaryAdvanceFirst::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.first');
        Route::get('/final', [SalaryAdvanceFinal::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.final');
        Route::get('/first-approval-view/{id}', [ViewFirstLevelAdvance::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.first-view');
        Route::get('/final-approval-view/{id}', [ViewFinalLevelAdvance::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.final-view');
        Route::get('setting/{id?}', [SalaryAdvanceSetting::class, '__invoke'])->middleware('auth')->name('advance-setting.edit');
    }
);

// Start of Department Route

Route::middleware('auth')->prefix('/')->group(function () {
    Route::get('/department', [Department::class, '__invoke'])->middleware('auth')->name('department');
    Route::get('/form/department', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/department');
    Route::get('/department/edit/{id}', EditDepartment::class)->middleware('auth')->name('department.edit');
    Route::get('/form/department/store', CreateDepartment::class, '__invoke')->middleware('auth')->name('form/department/store');
});

// End of Department Route

// Start of Designation Route

Route::middleware('auth')->prefix('/designation')->group(function () {
    Route::get('/designation', [ViewDesignation::class, '__invoke'])->middleware('auth')->name('designation');
    Route::get('/designation/edit/{id}', EditDesignation::class)->middleware('auth')->name('department.edit');
    // Route::get('/form/designation', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/designation');
    Route::get('/form/designation/store', [App\Livewire\Designation\Store::class, '__invoke'])->middleware('auth')->name('form/designation/store');
});
// End of Designation Route

// Start of Leave Route

Route::middleware('auth')->prefix('/leaves')->group(function () {
    Route::get('/edit/{id}', EditLeave::class)->middleware('auth')->name('leave.edit');
    Route::get('/employee/edit/{id}', EmployeeEditLeave::class)->middleware('auth')->name('leave.employee.edit');
    // Route::get('/form/designation', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/designation');
    Route::get('/admin/store', CreateLeave::class, '__invoke')->middleware('auth')->name('admin.leave.store');
    Route::get('/employee/store', CreateEmployeeLeave::class, '__invoke')->middleware('auth')->name('employee.leave.store');
});
// End of Leave Route

// Start of Payroll Route

Route::middleware('auth')->prefix('/payroll')->group(function () {

    Route::get('/payroll-items', [Payroll::class, '__invoke'])->middleware('auth')->name('payroll-items');
    // Route::get('/form/designation', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/designation');
    Route::get('/payroll-additions/store', [App\Livewire\Payroll\Store::class, '__invoke'])->middleware('auth')->name('payroll-additions/store');
    Route::get('/employee-salary', [App\Livewire\Payroll\Salary::class, '__invoke'])->middleware('auth')->name('employee-salary');
    Route::get('/salaries', [App\Livewire\Payroll\Generate::class, '__invoke'])->middleware('auth')->name('salaries');
    Route::get('/generate', [App\Livewire\Payroll\GeneratePayroll::class, '__invoke'])->middleware('auth')->name('generate');
    Route::get('/list', ListPayrolls::class, '__invoke')->middleware('auth')->name('payrolls.list');
    Route::get('salary-view/{id}', [App\Livewire\Payroll\SalaryView::class, '__invoke'])->middleware('auth')->name('salary-view');
    Route::get('/store-salary', [App\Livewire\Payroll\SalaryStore::class, '__invoke'])->middleware('auth')->name('store-salary');
    Route::get('/deductions', [App\Livewire\Payroll\Deductions::class, '__invoke'])->middleware('auth')->name('deductions');
    Route::get('/earnings', [App\Livewire\Payroll\Earnings::class, '__invoke'])->middleware('auth')->name('earnings');
    Route::get('/employer-contributions', [App\Livewire\Payroll\EmployerContribution::class, '__invoke'])->middleware('auth')->name('employer-contributions');
    Route::get('/export-payroll', PayrollDataExport::class, '__invoke')->middleware('auth')->name('payroll-data');
});
// End of Payroll Route

// Start of Payroll Payment

Route::middleware('auth')->prefix('/payroll-payment')->group(function () {
    Route::get('/list', ListPayrollPayments::class, '__invoke')->middleware('auth')->name('payroll-payments.list');
    Route::get('/show/{salary_payroll}', ViewSalaryPayrollPayment::class, '__invoke')->middleware('auth')->name('salary-payroll-payment.show');
});

Route::middleware('auth')->prefix('/code')->group(function () {
    Route::get('/list', ListSystemCodes::class, '__invoke')->middleware('auth')->name('system-codes.list');
    Route::get('/edit/{id?}', EditSystemCode::class)->middleware('auth')->name('system-code.edit');
});

// End of Payroll Payment

Route::middleware('auth')->prefix('/payrollsettings')->group(function () {
    /** Start of Payroll Settings */
    Route::get('/bankssettings', BankSettings::class, '__invoke')->middleware('auth')->name('bankssettings');
    Route::get('/income-tax-settings', [App\Livewire\Payroll\IncomeTaxSettings::class, '__invoke'])->middleware('auth')->name('income-tax-settings');
    Route::post('/income-tax-settings/store', [App\Livewire\Payroll\IncomeTaxSettings::class, 'store'])->middleware('auth')->name('income-tax-settings.store');
    Route::get('/pension-settings', [App\Livewire\Payroll\PensionSettings::class, '__invoke'])->middleware('auth')->name('pension-settings');
    Route::get('/benefits-settings', [App\Livewire\Payroll\BenefitsSettings::class, '__invoke'])->middleware('auth')->name('benefits-settings');
    // Route::get('/companyvehiclessettings', 'companyVehiclesSettings')->middleware('auth')->name('payrollsettings/companyvehiclessettings');
    Route::get('/payeesettings', [App\Livewire\Payroll\PayeeSettings::class, '__invoke'])->middleware('auth')->name('payeesettings');
    Route::post('/payeesettings/store', [App\Livewire\Payroll\PayeeSettings::class, 'store'])->middleware('auth')->name('payeesettings.store');
    Route::get('/nhifsettings', [App\Livewire\Payroll\NhifSettings::class, '__invoke'])->middleware('auth')->name('nhifsettings');
    Route::get('/edit-nhif/{id}', EditNhif::class, '__invoke')->middleware('auth')->name('nhif.edit');
    Route::get('/list-nhif-settings', ListNhifSettings::class, '__invoke')->middleware('auth')->name('nhif-settings.list');
    Route::get('/edit-nssf/{id}', EditNhif::class, '__invoke')->middleware('auth')->name('nssf.edit');
    Route::get('/nssfsettings', [App\Livewire\Payroll\Settings\NssfSettings::class, '__invoke'])->middleware('auth')->name('nssfsettings');
    Route::get('/nssfsettings/edit/{id}', EditNssf::class, '__invoke')->middleware('auth')->name('nssfsettings.edit');
    Route::post('/nssfsettings/store', [App\Livewire\Payroll\NssfSettings::class, 'store'])->middleware('auth')->name('nssfsettings.store');
    // Route::get('/salaryproratingsettings', 'incomeTaxSettings')->middleware('auth')->name('payrollsettings/salaryproratingsettings');
    // Route::get('/roundingsettings', 'roundingSettings')->middleware('auth')->name('payrollsettings/roundingsettings');
    // Route::get('/payrollpreferencessettings', 'payrollPreferencesSettings')->middleware('auth')->name('payrollsettings/payrollpreferencessettings');
    Route::get('/currency-converter', CurrencyConverter::class, '__invoke')->middleware('auth')->name('currency-converter');
    /** End of Payroll Settings */
});

Route::middleware('auth')->prefix('/currency-converter')->group(function () {
    Route::get('/list', ListCurrencyConversionRates::class)->name('currency-conversion-rates.list');
    Route::get('/edit/{id?}', EditCurrencyConversionRate::class)->name('currency-conversion-rates.edit');
});

Route::middleware('auth')->prefix('/banks')->group(function () {
    Route::get('/list', Banks::class)->name('banks.index');
    Route::get('/edit/{id?}', EditBank::class)->name('bank.edit');
    Route::get('/view/{id}', ViewBank::class)->name('bank.view');
});

Route::middleware('auth')->prefix('/approval-workflows')->group(function () {
    Route::get('/list', ApprovalWorkflows::class)->name('approval-workflows.index');
    Route::get('/edit/{id?}', EditApprovalWorkflow::class)->name('approval-workflow.edit');
    Route::get('/view/{id}', ViewApprovalWorkflow::class)->name('approval-workflow.view');
});

Route::middleware('auth')->prefix('/settings/id-auto-generation')->group(function () {
    Route::get('/edit/{id?}', IdAutoGeneration::class)->name('id-auto-generation.edit');
});

// ###############################################
Route::middleware('auth')->prefix('/payroll-p9')->group(function () {
    Route::get('/list', ListP9Forms::class)->name('p9s.index');
    // Route::get('/edit/{id?}', EditP9Form::class)->name('bank.edit');
    // Route::get('/view/{id}', ViewP9Form::class)->name('bank.view');
});

Route::middleware('auth')->prefix('/payroll-years')->group(function () {
    Route::get('/list', PayrollYears::class)->name('p-years.index');
    // Route::get('/edit/{id?}', EditP9Form::class)->name('bank.edit');
    Route::get('/edit/{id?}', EditPayrollYear::class)->name('p-year.edit');
});

// ###############################################

//################################################
Route::middleware('auth')->prefix('payees')->group(function () {
    Route::get('/list', ListIncomeTax::class)->name('income-taxes');
    Route::get('/edit/{id}', EditIncomeTax::class)->name('edit.income-taxes');
});
//################################################

Route::middleware('auth')->prefix('/payee')->group(function () {
    Route::get('/list', PayeeList::class)->name('payee.index');
    Route::get('/edit/{id}', EditPayee::class)->name('payee.edit');
});

Route::middleware('auth')->prefix('/clients')->group(function () {
    Route::get('/list', Clients::class)->name('clients.index');
    // Route::get('/edit/{id?}', EditClient::class)->name('client.edit');
    Route::get('/edit/{id?}', CreateClient::class)->name('client.edit');
    Route::get('/view/{id}', ViewClient::class)->name('client.view');
});

Route::middleware('auth')->prefix('/dashboard')->group(function () {
    Route::get('/ceo-dashboard', CeoDashboard::class)->name('ceo.dashboard');
    Route::get('/hr-dashboard', HrDashboard::class)->name('hr.dashboard');
    Route::get('/view', ViewDashboard::class)->name('dashboard');

    // Route::get('/create', EditClient::class)->name('client.edit');
    // Route::get('/edit/{id?}', EditClient::class)->name('client.edit');
});

Route::middleware('auth')->prefix('/proposals')->group(function () {
    Route::prefix('templates')->group(function () {
        Route::get('/', ListProposalTemplates::class)->name('proposals.templates');
        Route::get('edit/{template_id?}', EditProposalTemplate::class)->name('proposals.templates.edit');
    });
});

Route::middleware('auth')->prefix('/suppliers')->group(function () {
    Route::get('/list', Suppliers::class)->name('suppliers.index');
    Route::get('/edit/{id?}', EditSupplier::class)->name('supplier.edit');
    Route::get('/view/{id}', ViewSupplier::class)->name('supplier.view');
    Route::get('/export/pdf', ExportSuppliers::class)->name('suppliers.export-pdf');
});

Route::middleware('auth')->prefix('/procurement/budgets')->group(function () {
    Route::get('/list', BudgetForProcurement::class)->name('procurement-budgets.index');
    Route::get('/view/{id}', ViewBudgetForProcurement::class)->name('procurement-budgets.view');
});

Route::middleware('auth')->prefix('/requisition')->group(function () {
    Route::get('/list', Requisition::class)->name('requisition.index');
    Route::get('/edit/{id?}', EditRequisition::class)->name('requisition.edit');
    Route::get('/view/{id}', ViewRequisition::class)->name('requisition.view');
});

Route::middleware('auth')->prefix('/imprests')->group(function () {
    Route::get('/edit/{id?}', EditImprest::class)->name('imprest.edit');
});

Route::middleware('auth')->prefix('travel-requisition')->group(function () {
    Route::get('/list', ListTravelRequisitions::class)->name('travel-requisitions.index');
    Route::get('/edit/{id?}', EditTravelRequisition::class)->name('travel-requisition.edit');
    Route::get('/view/{id}', ViewTravelRequisition::class)->name('travel-requisition.view');
});

Route::middleware('auth')->prefix('travel-requisition')->group(function () {
    Route::get('director/list', ListDirectorTravelRequisitions::class)->name('director-travel-requisitions.index');
    Route::get('director/view/{id}', ShowRequisition::class)->name('director-travel-requisition.view');
});

Route::middleware('auth')->prefix('travel-requisition')->group(function () {
    Route::get('finance/list', ListAccountsTravelRequisitions::class)->name('accounts-travel-requisitions.index');
    Route::get('accounts/view/{id}', ShowTravelRequisition::class)->name('accounts-travel-requisition.view');
});

Route::middleware('auth')->prefix('/purchase-order')->group(function () {
    Route::get('/list', PurchaseOrder::class)->name('purchase-orders.index');
    Route::get('/edit/{id?}', EditPurchaseOrder::class)->name('purchase-order.edit');
    Route::get('/view/{id}', ViewPurchaseOrder::class)->name('purchase-order.view');
});
Route::middleware('auth')->prefix('/debit-notes')->group(function () {
    Route::get('/list', DebitNote::class)->name('debit-notes.index');
    Route::get('/edit/{id?}', EditDebitNote::class)->name('debit-note.edit');
    Route::get('/view/{id}', ViewDebitNote::class)->name('debit-note.view');
});
Route::middleware('auth')->prefix('/taxes')->group(function () {
    Route::get('/list', Tax::class)->name('taxes.index');
    Route::get('/edit/{id?}', EditTax::class)->name('tax.edit');
});

Route::middleware('auth')->prefix('/finance')->group(function () {

    Route::prefix('/transaction-categories')->group(function () {
        Route::get('/list', TransactionCategory::class)->name('transaction-categories.index');
        Route::get('/create', CreateTransactionCategory::class)->name('transaction-category.create');
        Route::get('/edit/{id}', EditTransactionCategory::class)->name('transaction-category.edit');
    });

    Route::prefix('/grants')->group(function () {
        Route::get('/list', Grant::class)->name('grants.index');
        Route::get('/edit/{id?}', EditGrant::class)->name('grant.edit');
        Route::get('/view/{id}', ViewGrant::class)->name('grant.view');
    });

    Route::prefix('/other-incomes')->group(function () {
        Route::get('/list', ListOtherIncomes::class)->name('other-incomes.list');
        Route::get('/edit/{id?}', EditOtherIncome::class)->name('other-income.edit');
        Route::get('/view/{id}', ViewOtherIncome::class)->name('other-income.view');
    });

    Route::prefix('/budgets')->group(function () {
        Route::get('/list', Budget::class)->name('budgets.index');
        Route::get('/edit/{id?}', EditBudget::class)->name('budget.edit');
        Route::get('/view/{id}', ViewBudget::class)->name('budget.view');
    });

    Route::prefix('/bills')->group(function () {
        Route::get('/list', Bills::class)->name('bills.index');
        Route::get('/edit/{id?}', EditBill::class)->name('bill.edit');
    });

    Route::prefix('/requisitions')->group(function () {
        Route::get('/list', RequisitionsForAccounts::class)->name('account-requisition.index');
        Route::get('/view/{id}', ViewRequisitionForAccounts::class)->name('account-requisition.view');
    });

    Route::prefix('/purchase-orders')->group(function () {
        Route::get('/list', PurchaseOrderForAccounts::class)->name('account-purchase-order.index');
        Route::get('/view/{id}', ViewPurchaseOrderForAccounts::class)->name('account-purchase-order.view');
    });

    Route::prefix('/account-types')->group(function () {
        Route::get('/list', AccountType::class)->name('account-type.index');
        Route::get('/create', CreateAccountType::class)->name('account-type.create');
        Route::get('/edit/{id}', EditAccountType::class)->name('account-type.edit');
    });

    Route::prefix('/accounts')->group(function () {
        Route::get('/list', Account::class)->name('accounts.index');
        Route::get('/edit/{id?}', EditAccount::class)->name('account.edit');
        Route::get('/show/{id}', ShowAccount::class)->name('account.show');
    });
    Route::prefix('/invoices')->group(function () {
        Route::get('/list', Invoice::class)->name('invoices.index');
        Route::get('/edit/{id?}', EditInvoice::class)->name('invoice.edit');
        Route::get('/view/{id}', ViewInvoice::class)->name('invoice.view');
    });
    Route::prefix('/payments')->group(function () {
        Route::get('/list', Payment::class)->name('payments.index');
        Route::get('/create', CreatePayment::class)->name('payment.create');
        Route::get('/edit/{id}', EditPayment::class)->name('payment.edit');
    });
    Route::prefix('/bills')->group(function () {
        Route::get('/list', Bills::class)->name('bills.index');
        Route::get('/edit/{id?}', EditBill::class)->name('bill.edit');
    });
    Route::prefix('/expenses')->group(function () {
        Route::get('/list', Expenses::class)->name('expenses.index');
        Route::get('/edit/{id?}', EditExpense::class)->name('expense.edit');
        Route::get('/view/{id?}', ViewExpense::class)->name('expense.view');
    });

    Route::prefix('/credit-notes')->group(function () {
        Route::get('/list', CreditNote::class)->name('credit-notes.index');
        Route::get('/edit/{id?}', EditCreditNote::class)->name('credit-note.edit');
        Route::get('/view/{id}', ViewCreditNote::class)->name('credit-note.view');
    });
    Route::prefix('/withholding-certificates')->group(function () {
        Route::get('/list', WithholdingCertificate::class)->name('withholding-certificates.index');
        Route::get('/edit/{id?}', EditWithholdingCertificate::class)->name('withholding-certificate.edit');
        Route::get('/view/{id}', ViewWithholdingCertificate::class)->name('withholding-certificate.view');
    });
    Route::prefix('/manual-journal')->group(function () {
        // Route::get('/list', ManualJournal::class)->name('manual-journals.index');
        Route::get('/edit/{id?}', EditManualJournal::class)->name('manual-journal.edit');
        // Route::get('/view/{id}', ViewManualJournal::class)->name('manual-journal.view');
    });
    Route::prefix('/transactions')->group(function () {
        Route::get('/list', ViewTransactions::class)->name('transactions');
        // Route::get('/create', CreateAccount::class)->name('account.create');
        // Route::get('/edit/{id}', EditAccount::class)->name('account.edit');
    });
    Route::prefix('/financial-periods')->group(function () {
        Route::get('/list', FinancialPeriods::class)->name('financial-periods.index');
        Route::get('/edit/{id?}', EditFinancialPeriod::class)->name('financial-period.edit');
        Route::get('/view/{id}', ViewFinancialPeriod::class)->name('financial-period.view');
    });
})->middleware('auth');

Route::middleware('auth')->prefix('/director')->group(function () {

    Route::prefix('/requisitions')->group(function () {
        Route::get('/list', RequisitionForDirectors::class)->name('director-requisition.index');
        Route::get('/view/{id}', ViewRequisitionForDirectors::class)->name('director-requisition.view');
    });
    Route::prefix('/purchase-orders')->group(function () {
        Route::get('/list', PurchaseOrderForDirectors::class)->name('director-purchase-orders.index');
        Route::get('/view/{id}', ViewPurchaseOrderForDirectors::class)->name('director-purchase-orders.view');
    });
    Route::prefix('/budgets')->group(function () {
        Route::get('/list', BudgetForDirectors::class)->name('director-budgets.index');
        Route::get('/view/{id}', ViewBudgetForDirectors::class)->name('director-budgets.view');
    });

    Route::prefix('/minutes')->group(function () {
        Route::get('/list', ListMinutes::class)->name('minutes.index');
        Route::get('/edit/{minute_id?}', EditMinute::class)->name('minute.edit');
        Route::get('/show/{minute_id}', ShowMinute::class)->name('minute.show');
    });

    Route::prefix('/schedules')->group(function () {
        Route::get('/list', ListSchedules::class)->name('schedules.index');
        Route::get('/edit/{schedule_id?}', EditSchedule::class)->name('schedule.edit');
        Route::get('/show/{schedule_id}', ShowSchedule::class)->name('schedule.show');
    });

    Route::prefix('/board/members')->group(function () {
        Route::get('/list', BoardMembers::class)->name('board_members.index');
        Route::get('/edit/{member_id?}', EditBoardMember::class)->name('board_member.edit');
        // Route::get('/show/{schedule_id}', ShowSchedule::class)->name('schedule.show');
    });
});
Route::middleware('auth')->prefix('/banking')->group(function () {
    Route::get('/bank-accounts/list', ListBankAccounts::class)->name('bank-accounts.list');
    Route::get('/account-transfers', ListBankAccountTransfers::class)->name('account-transfers.list');
    Route::get('/account-transfer/edit/{id?}', EditBankAccountTransfer::class)->name('account-transfer.edit');
    Route::prefix('/expenses-payments')->group(function () {
        Route::get('/list', ExpensePayments::class)->name('expenses-payments.index');
        Route::get('/edit/{id?}', EditExpensePayment::class)->name('expense-payment.edit');
        Route::get('/view/{id?}', ViewExpensePayment::class)->name('expense-payment.view');
        Route::get('/payment-vouchers', ListPaymentVouchers::class)->name('payment-vouchers.list');

    });

    Route::prefix('/cheques')->group(function () {
        Route::get('/list', ListCheques::class)->name('cheques.list');
        Route::get('/edit/{id?}', EditCheque::class)->name('cheque.edit');
        Route::get('/show/{id}', ShowCheque::class)->name('cheque.show');
    });
    Route::prefix('/account-charges')->group(function () {
        Route::get('/list', AccountCharges::class)->name('account-charges.index');
        Route::get('/edit/{id?}', EditAccountCharge::class)->name('account-charge.edit');
        Route::get('/view/{id}', ViewAccountCharge::class)->name('account-charge.view');
    });
    Route::prefix('/refunds')->group(function () {
        Route::get('/list', Refunds::class)->name('refunds.index');
        Route::get('/edit/{id?}', EditRefund::class)->name('refund.edit');
        Route::get('/view/{id}', ViewRefund::class)->name('refund.view');
    });
    Route::prefix('/bank-reconciliations')->group(function () {
        Route::get('/list', BankReconciliations::class)->name('reconciliations.index');
        Route::get('/edit/{id?}', EditBankReconciliation::class)->name('reconciliation.edit');
        Route::get('/view/{id}', ViewBankReconciliation::class)->name('reconciliation.view');
    });
})->middleware('auth');

Route::middleware('auth')->prefix('/financial-reports')->group(function () {
    Route::get('/balance-sheet', ViewBalanceSheet::class)->name('balance-sheet');
    Route::get('/{balance_sheet_id}/excel', DownloadBalanceSheetExcelController::class)->name('financial-reports.balance-sheet.excel');
    Route::get('/trial-balance', ViewTrialBalance::class)->name('trial-balance');
    Route::get('/income-statement', ViewIncomeStatement::class)->name('income-statement');
    Route::get('/cash-flow', ViewCashFlowStatement::class)->name('cash-flow');
    Route::get('/project-reports', ViewProjectReports::class)->name('project-reports');
    Route::get('/profit-and-loss', ViewProfitAndLossStatement::class)->name('profit-and-loss');
    Route::get('/donor-reports', DonorReports::class)->name('donor-reports');
    Route::get('/partner-reports', ListPartnerReports::class)->name('partner-reports');
    Route::get('/donor/{id}/view', ViewDonorAccount::class)->name('donor-account');
    Route::get('/donor/{id}/view/project/{project_id}', ShowDonorProject::class)->name('donor-account.project.view');
    Route::get('/donor/{id}/view/project/{project_id}/budget-line/{sub_project_id}', ShowDonorSubProject::class)->name('donor-account.sub-project.view');
    Route::get('/partner/{id}/view', ViewPartnerAccount::class)->name('partner-account');
})->middleware('auth');

Route::middleware('auth')->prefix('/bank-accounts')->group(function () {
    Route::get('/list', BankAccount::class)->name('bank-accounts.index');
    // Route::get('/edit/{id?}', function () {
    //     return 1;
    // })->name('bacc.edit');
    Route::get('/edit/{id?}', App\Livewire\BankAccount\EditBankAccount::class)->name('bank-account.edit');
})->middleware('auth');

Route::middleware('auth')->prefix('/payroll-settings')->group(function () {
    Route::get('/salary_structures', ListSalaryStructures::class)->name('payroll.salary-structures');
    Route::get('/salary_structures/edit/{salary_structure_id?}', EditSalaryStructure::class)->name('payroll.salary-structures.edit');

    Route::get('/salary_rules', ListSalaryRules::class)->name('payroll.salary-rules');
    Route::get('/salary_rules/edit/{salary_rule_id?}', EditSalaryRule::class)->name('payroll.salary-rules.edit');
    Route::get('/employee-rules', EditEmployeeSalaryRules::class)->name('payroll.employee-rules');

    Route::get('/nssf', EditNssfSalaryRule::class)->name('payroll.settings.nssf');
    Route::get('/paye', EditPayeSalaryRule::class)->name('payroll.settings.paye');
    Route::get('/nhif', EditNhifSalaryRule::class)->name('payroll.settings.nhif');
});

Route::middleware('auth')->prefix('/salary_payroll')->group(function () {
    Route::get('/', ListSalaryPayrolls::class)->name('payroll.salary-payrolls');
    Route::get('/payslips', ListEmployeePayslips::class)->name('payroll.payslips');
    Route::get('/edit/{salary_payroll_id?}', EditSalaryPayroll::class)->name('payroll.salary-payrolls.edit');
    Route::get('/show/{salary_payroll}', ViewSalaryPayroll::class)->name('payroll.salary-payrolls.show');
    Route::get('/{salary_payroll_id}/excel', DownloadPayrollExcelController::class)->name('payroll.salary-payrolls.excel');
    Route::get('/{salary_payroll_id}/p10/excel', DownloadP10ExcelController::class)->name('payroll.salary-payrolls.p10.excel');

    Route::get('/payslips/{payslip}/pdf', ExportSalaryPayslip::class)->name('payroll.salary-payrolls.payslips.pdf');

    Route::get('/p9s', ListAllEmployeesP9s::class)->name('payroll.salary-payrolls.p9s');
    Route::get('/p9s/{employee}', ListEmployeeP9s::class)->name('payroll.salary-payrolls.p9s.show');
    Route::get('/p9s/{employee}/{year}/pdf', ExportSalaryP9::class)->name('payroll.salary-payrolls.p9s.show.pdf');
});

Route::get('/notification', function () {
    $order = \App\Models\PurchaseOrder::find(1);

    return (new \App\Notifications\NotifySupplierPurchaseOrderDetails($order))
        ->toMail($order->supplier);
});

Route::middleware('auth')->prefix('/lms')->group(function () {
    Route::get('/courses', LmsManager::class)->defaults('section', 'courses')->name('lms.courses');
    Route::get('/courses/edit/{course_id?}', EditCourse::class)->name('lms.courses.edit');
    Route::get('/categories', LmsManager::class)->defaults('section', 'categories')->name('lms.categories');
    Route::get('/instructors', LmsManager::class)->defaults('section', 'instructors')->name('lms.instructors');
    Route::get('/subscription-plans', LmsManager::class)->defaults('section', 'subscription-plans')->name('lms.subscription-plans');
});

Route::middleware('auth')->prefix('/travel')->group(function () {
    Route::get('/list', TravelList::class)->name('travel.list');
    Route::get('/list/create', CreateTravel::class)->name('travel.create');
    Route::get('/list/edit/{id}', EditTravel::class)->name('travel.edit');

    Route::get('/show/{id}', ShowTravel::class)->name('travel.show');

    Route::get('/approval/list', TravelApprovalList::class)->name('travel-approval.list');
});

Route::middleware('auth')->prefix('/knowledgebase')->group(function () {
    Route::get('/categories', ListKnowledgebaseCategories::class)->name('knowledgebase.categories');
    Route::get('/categories/edit/{category_id?}', EditKnowledgebaseCategory::class)->name('knowledgebase.categories.edit');

    Route::get('/publications', ListKnowledgebasePublications::class)->name('knowledgebase.publications');
    Route::get('/publications/edit/{publication_id?}', EditKnowledgebasePublication::class)->name('knowledgebase.publications.edit');

    Route::get('/policies', ListPolicies::class)->name('knowledgebase.policies');
    Route::get('/policies/edit/{policy_id?}', EditPolicy::class)->name('knowledgebase.policies.edit');

    Route::get('/show/{policy_id}', ShowPolicy::class)->name('knowledgebase.policies.show');

    Route::get('/appraisals', ListStaffEvaluations::class)->name('knowledgebase.staff-evaluations.index');
    Route::get('/employee-appraisals', ListEmployeeAppraisals::class)->name('appraisals.employee-appraisals.list');
    Route::get('/supervisor-appraisals', ListSupervisorAppraisals::class)->name('appraisals.supervisor-appraisals.list');
    Route::get('/appraisals/summaries', ListAppraisalSummaries::class)->name('appraisals.summaries.list');
    Route::get('/appraisals/edit/{appraisal_id?}', EditStaffEvaluation::class)->name('knowledgebase.staff-evaluation.edit');
    Route::get('/appraisals/template/edit/{template_id?}', EditAppraisalTemplate::class)->name('knowledgebase.appraisal-template.edit');
    Route::get('/appraisals/supervisor/edit/{appraisal_id?}', SupervisorAppraisal::class)->name('knowledgebase.supervisor.edit');

    Route::get('/appraisals/summary/{appraisal_id?}', AppraisalSummary::class)->name('knowledgebase.summary.edit');
    Route::get('/appraisal/view/{appraisal_id}', ShowAppraisal::class, '__invoke__')->name('appraisal.show');
});

Route::middleware('auth')->prefix('/asset')->group(function () {
    Route::get('/list', AssetList::class)->name('asset.list');
    Route::get('/list/create', CreateAsset::class)->name('asset.create');
    Route::get('/list/edit/{id}', EditAsset::class)->name('asset.edit');

    Route::get('/assigne/list', AssetAssigneList::class)->name('asset.assigne-list');
    Route::get('/assigne/create', CreateAssetAssigne::class)->name('asset.assigne-create');
});

Route::middleware('auth')->prefix('/project')->group(function () {
    // project
    Route::get('/home', HomeProjects::class)->name('project.home');
    Route::get('/list', ProjectList::class)->name('project.list');
    Route::get('/list/create', CreateProject::class)->name('project.create');
    Route::get('/list/edit/{id}', EditProject::class)->name('project.edit');
    Route::get('/list/view/{id}', ViewProject::class)->name('project.view');

    // Task
    // Route::get('/tasks/{id}', TaskList::class)->name('project.tasks');
    Route::get('/tasks/create/{id}', CreateTask::class)->name('project.tasks-create');
    Route::get('/tasks/edit/{projectId}/{taskId}', EditTask::class)->name('project.task-edit');

    // Issues
    Route::get('/issues', IssueList::class)->name('project.issues');
    Route::get('/issues/create/{id?}', CreateIssue::class)->name('project.issues-create');
    Route::get('/issues/edit/{id}', EditIssue::class)->name('project.issues-edit');

    // Milestone
    Route::get('/milestones/{id}', MilestoneList::class)->name('project.milestones');
    Route::get('/milestone/create/{id}', CreateMilestone::class)->name('project.milestones-create');
    Route::get('/milestones/edit/{projectId}/{id}', EditMilestone::class)->name('project.milestones-edit');

    // report
    Route::get('/pdf', [TestController::class, 'exportPdf']);

    // chat
    Route::get('/chat', Chat::class)->name('project.chat');

    // timesheet
    Route::get('/timesheet', Timesheet::class)->name('project.timesheet');
    Route::get('/timesheet/tasks', ViewTimesheetTask::class)->name('project.timesheet.tasks');
    Route::get('/timesheet/approval', TimesheetApprovalList::class)->name('project.timesheet-approvals');

    // project budget
    Route::get('/budget/list', ProjectBudgetList::class)->name('project.budget');
    Route::get('/budget/create', ProjectCreateBudget::class)->name('project.budget-create');
    Route::get('/budget/edit/{id}', ProjectEditBudget::class)->name('project.budget-edit');
    Route::get('/budget/view/{id}', ProjectViewBudget::class)->name('project.budget-view');

    // task
    Route::get('/tasks/list/{id}', ProjectsTaskList::class)->name('project.tasks.list');
});

Route::middleware('auth')->prefix('/report')->group(function () {

    // Project
    Route::get('/project/list', ProjectReport::class)->name('report.project');
    // Task
    Route::get('/task/list', TaskReport::class)->name('report.tasks');
    // Timesheet
    Route::get('/timesheet', TimesheetReport::class)->name('report.timesheet');
    Route::get('/timesheet/tasks/{id?}/{user_id?}', ViewTimesheetTaskReport::class)->name('report.timesheet.tasks');
    // Budget
    Route::get('/budget/list', BudgetReport::class)->name('report.budget');
    // Asset
    Route::get('/asset/list', AssetReport::class)->name('report.asset');
    // Milestone
    Route::get('/milestone/list', MilestoneReport::class)->name('report.milestone');
});

Route::middleware('auth')->prefix('/proposals')->group(function () {
    Route::get('/', ListProposals::class)->name('proposals');
    Route::get('/show/{proposal_id}', ShowProposal::class)->name('proposals.show');

    Route::prefix('templates')->group(function () {
        Route::get('/', ListProposalTemplates::class)->name('proposals.templates');
        Route::get('edit/{template_id?}', EditProposalTemplate::class)->name('proposals.templates.edit');
        Route::get('show/{template}', ShowProposalTemplate::class)->name('proposals.templates.show');
    });
});

Route::middleware(['auth', 'can:do-partner-actions'])->prefix('/partners')->group(function () {
    Route::prefix('/proposals')->group(function () {
        Route::get('/', ListPartnerProposal::class)->name('partners.proposals');
        Route::get('edit/{proposal_id?}', EditProposal::class)->name('partners.proposals.edit');
        Route::get('{proposal}/budget/print', [EditProposal::class, 'printBudget'])->name('partners.proposals.budget.print');
    });
});

Route::middleware('auth')->get('discussions/{discussion}', EditDiscussion::class)->name('discussions');
Route::middleware('auth')->get('model_budgets/{budget}', EditModelBudget::class)->name('model_budgets.edit');

Route::middleware('auth')->prefix('/settings')->group(function () {
    Route::get('roles', ListRoles::class)->name('settings.roles');
    Route::get('roles/edit/{role_id?}', EditRole::class)->name('settings.roles.edit');
});

Route::middleware('auth')->prefix('/thematic-areas')->group(function () {
    Route::get('/', ListThematicAreas::class)
        ->name('thematic-areas');
    Route::get('/edit/{thematic_area_id?}', EditThematicArea::class)
        ->name('thematic-areas.edit');
});
// Start of Employee Route

Route::middleware('auth')->prefix('/employees')->group(function () {
    Route::get('/list-disabled', ListDisabled::class)->name('disabled-employees.index');
    Route::get('/view-employees', ViewEmployees::class)->name('employees.view-employees');
    Route::get('all/employee/store/{id?}', SaveEmployee::class, '__invoke__')->middleware('auth')->name('all/employee/store');
    Route::get('/holiday/edit/{id?}', StoreHoliday::class, '__invoke')->middleware('auth')->name('holiday-form');
    Route::get('all/employee/save-file', SaveEmployee::class)->middleware('auth')->name('all/employee/save-file');
    Route::get('all/employee/view/edit/{id}', EditEmployee::class)->middleware('auth')->name('all/employee/view/edit');
    Route::get('/disable/{id}', EditDisabled::class)->middleware('auth')->name('disabled.edit');
    Route::get('all/employee/view/profile/{rec_id}', Profile::class)->middleware('auth')->name('all/employee/view/profile');
    Route::get('/holidays', [Holiday::class, '__invoke'])->name('holidays');
    Route::get('/holiday/edit/{id}', EditHoliday::class)->middleware('auth')->name('holiday.edit');
    Route::post('form/holidays/save', [StoreHoliday::class, 'saveRecord'])->middleware('auth')->name('form/holidays/save');
    Route::get('/admin-leaves', [Leaves::class, '__invoke'])->middleware('auth')->name('admin.leaves');
    Route::get('/new-leave-page', [CreateLeave::class, '__invoke'])->middleware('auth')->name('new-leave-page');
    Route::post('form/leaves/save', [Leaves::class, 'saveRecord'])->middleware('auth')->name('form/leaves/save');
    Route::get('/gender', [Gender::class, '__invoke'])->middleware('auth')->name('gender.list');
    Route::get('/marital-status', [MaritalStatus::class, '__invoke'])->middleware('auth')->name('marital-status.list');
    Route::get('/marital-status/edit/{id?}', [EditMaritalStatus::class, '__invoke'])->middleware('auth')->name('marital-status.edit');
    Route::get('/type-of-employeement', [TypeOfEmployeement::class, '__invoke'])->middleware('auth')->name('type-of-employeement.list');
    Route::get('/type-of-employment/edit/{id?}', [EditTypeOfEmployeement::class, '__invoke'])->middleware('auth')->name('type-of-employment.edit');
    Route::get('/gender/edit/{id?}', [EditGender::class, '__invoke'])->middleware('auth')->name('gender.edit');
    Route::get('/position-level', [PositionLevel::class, '__invoke'])->middleware('auth')->name('position-level.list');
    Route::get('/position-level/edit/{id?}', [EditPositionLevel::class, '__invoke'])->middleware('auth')->name('position-level.edit');

    //Employee Payroll Settings
    Route::get('/payroll-settings', EmployeePayrollSettings::class)->middleware('auth')->name('payroll-settings');
})->middleware('auth');

Route::middleware('auth')->prefix('employee-reports')->group(function () {
    Route::get('/information', EmployeeInformation::class)->middleware('auth')->name('employee-information.view');
    Route::get('/salaries', Salaries::class)->middleware('auth')->name('salaries.report');
    Route::get('/leaves', LeaveReport::class)->middleware('auth')->name('leaves.report');
    Route::get('/advances', SalaryAdvanceReport::class)->middleware('auth')->name('salary-advances.report');
})->middleware('auth');

Route::middleware('auth')->prefix('/employees')->group(function () {
    Route::get('/employee-leaves', [EmployeeLeave::class, '__invoke'])->middleware('auth')->name('employee.leaves');
});

Route::middleware('auth')->prefix('/settings')->group(function () {
    Route::get('/leave/approver/{id?}', [LeaveApproval::class, '__invoke'])->middleware('auth')->name('leave.approver');
    Route::get('/leave/approver/edit/{id?}', [EditLeaveApprover::class, '__invoke'])->middleware('auth')->name('edit.leave.approver');
    Route::get('/leave/types', [LeaveType::class, '__invoke'])->middleware('auth')->name('leave.types');
    Route::get('/leave/period', [LeavePeriod::class, '__invoke'])->middleware('auth')->name('leave.period');
    Route::get('/leave/entitlement/{id?}', [Entitlement::class, '__invoke'])->middleware('auth')->name('leave.entitlement');
    Route::get('/leave/edit-entitlement/{id?}', [EditEntitlement::class, '__invoke'])->middleware('auth')->name('leave.entitlement.edit');
});

Route::middleware('auth')->prefix('/leave-approvals')->group(function () {
    Route::get('/first', [FirstLevelApproval::class, '__invoke'])->middleware('auth')->name('leave.first-approval');
    Route::get('/first/{id}', [FirstLevelLeaveView::class, '__invoke'])->middleware('auth')->name('leave.first-approval.view');
    Route::get('/final', [FinalLevelApproval::class, '__invoke'])->middleware('auth')->name('leave.final-approval');
    Route::get('/final/{id}', [FinalLevelLeaveView::class, '__invoke'])->middleware('auth')->name('leave.final-approval.view');
});

Route::middleware('auth')->prefix('/leaves')->group(function () {
    Route::get('/manage', [ManageLeave::class, '__invoke'])->middleware('auth')->name('leave.manage');
    Route::get('/approvers', [ListLeaveApprovers::class, '__invoke'])->middleware('auth')->name('leave.approvers');
    Route::get('/leave-types', [ListLeaveTypes::class, '__invoke'])->middleware('auth')->name('leave.types.view');
    Route::get('/leave-periods', [ListLeavePeriods::class, '__invoke'])->middleware('auth')->name('leave.periods.view');
    Route::get('/leave-entitlements', [ListEntitlements::class, '__invoke'])->middleware('auth')->name('leave.entitlements.view');
    Route::get('/leave-requests', [ListRequests::class, '__invoke'])->middleware('auth')->name('leave.requests.view');
    Route::get('/leave-type/{id?}', [EditLeaveType::class, '__invoke'])->middleware('auth')->name('leave.type.edit');
    Route::get('/leave-period/{id?}', [EditLeavePeriod::class, '__invoke'])->middleware('auth')->name('leave.period.edit');
    Route::get('/leave-request/{id}', [ViewLeaveRequest::class, '__invoke'])->middleware('auth')->name('leave.request.view');
    Route::get('/leave-approver/{id}', [EditLeaveApprover::class, '__invoke'])->middleware('auth')->name('leave.approver.edit');
});
// End Employee Route

Route::middleware('auth')->prefix('/salary-advance')->group(
    function () {
        Route::get('/request/{id?}', [SalaryAdvanceRequest::class, '__invoke'])->middleware('auth')->name('salary-advance.view');
        Route::get('/list', [ListSalaryAdvances::class, '__invoke'])->middleware('auth')->name('salary-advances.list');
        Route::get('/first', [SalaryAdvanceFirst::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.first');
        Route::get('/final', [SalaryAdvanceFinal::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.final');
        Route::get('/first-approval-view/{id}', [ViewFirstLevelAdvance::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.first-view');
        Route::get('/final-approval-view/{id}', [ViewFinalLevelAdvance::class, '__invoke'])->middleware('auth')->name('salary-advance.approval.final-view');
        Route::get('setting/{id?}', [SalaryAdvanceSetting::class, '__invoke'])->middleware('auth')->name('advance-setting.edit');
    }
);

// Start of Department Route

Route::middleware('auth')->prefix('/')->group(function () {
    Route::get('/department', [Department::class, '__invoke'])->middleware('auth')->name('department');
    Route::get('/form/department', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/department');
    Route::get('/department/edit/{id}', EditDepartment::class)->middleware('auth')->name('department.edit');
    Route::get('/form/department/store', CreateDepartment::class, '__invoke')->middleware('auth')->name('form/department/store');
});

// End of Department Route

// Start of Designation Route

Route::middleware('auth')->prefix('/designation')->group(function () {
    Route::get('/designation', [ViewDesignation::class, '__invoke'])->middleware('auth')->name('designation');
    Route::get('/designation/edit/{id}', EditDesignation::class)->middleware('auth')->name('department.edit');
    // Route::get('/form/designation', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/designation');
    Route::get('/form/designation/store', [App\Livewire\Designation\Store::class, '__invoke'])->middleware('auth')->name('form/designation/store');
});
// End of Designation Route

// Start of Leave Route

Route::middleware('auth')->prefix('/leaves')->group(function () {
    Route::get('/edit/{id}', EditLeave::class)->middleware('auth')->name('leave.edit');
    Route::get('/employee/edit/{id}', EmployeeEditLeave::class)->middleware('auth')->name('leave.employee.edit');
    // Route::get('/form/designation', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/designation');
    Route::get('/admin/store', CreateLeave::class, '__invoke')->middleware('auth')->name('admin.leave.store');
    Route::get('/employee/store', CreateEmployeeLeave::class, '__invoke')->middleware('auth')->name('employee.leave.store');
});
// End of Leave Route

// Start of Payroll Route

Route::middleware('auth')->prefix('/payroll')->group(function () {

    Route::get('/payroll-items', [Payroll::class, '__invoke'])->middleware('auth')->name('payroll-items');
    // Route::get('/form/designation', [CreateDepartment::class, '__invoke'])->middleware('auth')->name('form/designation');
    Route::get('/payroll-additions/store', [App\Livewire\Payroll\Store::class, '__invoke'])->middleware('auth')->name('payroll-additions/store');
    Route::get('/employee-salary', [App\Livewire\Payroll\Salary::class, '__invoke'])->middleware('auth')->name('employee-salary');
    Route::get('/salaries', [App\Livewire\Payroll\Generate::class, '__invoke'])->middleware('auth')->name('salaries');
    Route::get('/generate', [App\Livewire\Payroll\GeneratePayroll::class, '__invoke'])->middleware('auth')->name('generate');
    Route::get('/list', ListPayrolls::class, '__invoke')->middleware('auth')->name('payrolls.list');
    Route::get('salary-view/{id}', [App\Livewire\Payroll\SalaryView::class, '__invoke'])->middleware('auth')->name('salary-view');
    Route::get('/store-salary', [App\Livewire\Payroll\SalaryStore::class, '__invoke'])->middleware('auth')->name('store-salary');
    Route::get('/deductions', [App\Livewire\Payroll\Deductions::class, '__invoke'])->middleware('auth')->name('deductions');
    Route::get('/earnings', [App\Livewire\Payroll\Earnings::class, '__invoke'])->middleware('auth')->name('earnings');
    Route::get('/employer-contributions', [App\Livewire\Payroll\EmployerContribution::class, '__invoke'])->middleware('auth')->name('employer-contributions');
    Route::get('/export-payroll', PayrollDataExport::class, '__invoke')->middleware('auth')->name('payroll-data');
});
// End of Payroll Route

// Start of Payroll Payment

Route::middleware('auth')->prefix('/payroll-payment')->group(function () {
    Route::get('/list', ListPayrollPayments::class, '__invoke')->middleware('auth')->name('payroll-payments.list');
    Route::get('/show/{salary_payroll}', ViewSalaryPayrollPayment::class, '__invoke')->middleware('auth')->name('salary-payroll-payment.show');
});

Route::middleware('auth')->prefix('/code')->group(function () {
    Route::get('/list', ListSystemCodes::class, '__invoke')->middleware('auth')->name('system-codes.list');
    Route::get('/edit/{id?}', EditSystemCode::class)->middleware('auth')->name('system-code.edit');
});

// End of Payroll Payment

Route::middleware('auth')->prefix('/payrollsettings')->group(function () {
    /** Start of Payroll Settings */
    Route::get('/bankssettings', BankSettings::class, '__invoke')->middleware('auth')->name('bankssettings');
    Route::get('/income-tax-settings', [App\Livewire\Payroll\IncomeTaxSettings::class, '__invoke'])->middleware('auth')->name('income-tax-settings');
    Route::post('/income-tax-settings/store', [App\Livewire\Payroll\IncomeTaxSettings::class, 'store'])->middleware('auth')->name('income-tax-settings.store');
    Route::get('/pension-settings', [App\Livewire\Payroll\PensionSettings::class, '__invoke'])->middleware('auth')->name('pension-settings');
    Route::get('/benefits-settings', [App\Livewire\Payroll\BenefitsSettings::class, '__invoke'])->middleware('auth')->name('benefits-settings');
    // Route::get('/companyvehiclessettings', 'companyVehiclesSettings')->middleware('auth')->name('payrollsettings/companyvehiclessettings');
    Route::get('/payeesettings', [App\Livewire\Payroll\PayeeSettings::class, '__invoke'])->middleware('auth')->name('payeesettings');
    Route::post('/payeesettings/store', [App\Livewire\Payroll\PayeeSettings::class, 'store'])->middleware('auth')->name('payeesettings.store');
    Route::get('/nhifsettings', [App\Livewire\Payroll\NhifSettings::class, '__invoke'])->middleware('auth')->name('nhifsettings');
    Route::get('/edit-nhif/{id}', EditNhif::class, '__invoke')->middleware('auth')->name('nhif.edit');
    Route::get('/list-nhif-settings', ListNhifSettings::class, '__invoke')->middleware('auth')->name('nhif-settings.list');
    Route::get('/edit-nssf/{id}', EditNhif::class, '__invoke')->middleware('auth')->name('nssf.edit');
    Route::get('/nssfsettings', [App\Livewire\Payroll\Settings\NssfSettings::class, '__invoke'])->middleware('auth')->name('nssfsettings');
    Route::get('/nssfsettings/edit/{id}', EditNssf::class, '__invoke')->middleware('auth')->name('nssfsettings.edit');
    Route::post('/nssfsettings/store', [App\Livewire\Payroll\NssfSettings::class, 'store'])->middleware('auth')->name('nssfsettings.store');
    // Route::get('/salaryproratingsettings', 'incomeTaxSettings')->middleware('auth')->name('payrollsettings/salaryproratingsettings');
    // Route::get('/roundingsettings', 'roundingSettings')->middleware('auth')->name('payrollsettings/roundingsettings');
    // Route::get('/payrollpreferencessettings', 'payrollPreferencesSettings')->middleware('auth')->name('payrollsettings/payrollpreferencessettings');
    Route::get('/currency-converter', CurrencyConverter::class, '__invoke')->middleware('auth')->name('currency-converter');
    /** End of Payroll Settings */
});

Route::middleware('auth')->prefix('/currency-converter')->group(function () {
    Route::get('/list', ListCurrencyConversionRates::class)->name('currency-conversion-rates.list');
    Route::get('/edit/{id?}', EditCurrencyConversionRate::class)->name('currency-conversion-rates.edit');
});

Route::middleware('auth')->prefix('/banks')->group(function () {
    Route::get('/list', Banks::class)->name('banks.index');
    Route::get('/edit/{id?}', EditBank::class)->name('bank.edit');
    Route::get('/view/{id}', ViewBank::class)->name('bank.view');
});

Route::middleware('auth')->prefix('/approval-workflows')->group(function () {
    Route::get('/list', ApprovalWorkflows::class)->name('approval-workflows.index');
    Route::get('/edit/{id?}', EditApprovalWorkflow::class)->name('approval-workflow.edit');
    Route::get('/view/{id}', ViewApprovalWorkflow::class)->name('approval-workflow.view');
});

Route::middleware('auth')->prefix('/settings/id-auto-generation')->group(function () {
    Route::get('/edit/{id?}', IdAutoGeneration::class)->name('id-auto-generation.edit');
});

// ###############################################
Route::middleware('auth')->prefix('/payroll-p9')->group(function () {
    Route::get('/list', ListP9Forms::class)->name('p9s.index');
    // Route::get('/edit/{id?}', EditP9Form::class)->name('bank.edit');
    // Route::get('/view/{id}', ViewP9Form::class)->name('bank.view');
});

Route::middleware('auth')->prefix('/payroll-years')->group(function () {
    Route::get('/list', PayrollYears::class)->name('p-years.index');
    // Route::get('/edit/{id?}', EditP9Form::class)->name('bank.edit');
    Route::get('/edit/{id?}', EditPayrollYear::class)->name('p-year.edit');
});

// ###############################################

//################################################
Route::middleware('auth')->prefix('payees')->group(function () {
    Route::get('/list', ListIncomeTax::class)->name('income-taxes');
    Route::get('/edit/{id}', EditIncomeTax::class)->name('edit.income-taxes');
});
//################################################

Route::middleware('auth')->prefix('/payee')->group(function () {
    Route::get('/list', PayeeList::class)->name('payee.index');
    Route::get('/edit/{id}', EditPayee::class)->name('payee.edit');
});

Route::middleware('auth')->prefix('/clients')->group(function () {
    Route::get('/list', Clients::class)->name('clients.index');
    // Route::get('/edit/{id?}', EditClient::class)->name('client.edit');
    Route::get('/edit/{id?}', CreateClient::class)->name('client.edit');
    Route::get('/view/{id}', ViewClient::class)->name('client.view');
});

Route::middleware('auth')->prefix('/dashboard')->group(function () {
    Route::get('/ceo-dashboard', CeoDashboard::class)->name('ceo.dashboard');
    Route::get('/hr-dashboard', HrDashboard::class)->name('hr.dashboard');
    Route::get('/view', ViewDashboard::class)->name('dashboard');

    // Route::get('/create', EditClient::class)->name('client.edit');
    // Route::get('/edit/{id?}', EditClient::class)->name('client.edit');
});

Route::middleware('auth')->prefix('/proposals')->group(function () {
    Route::prefix('templates')->group(function () {
        Route::get('/', ListProposalTemplates::class)->name('proposals.templates');
        Route::get('edit/{template_id?}', EditProposalTemplate::class)->name('proposals.templates.edit');
    });
});

Route::middleware('auth')->prefix('/suppliers')->group(function () {
    Route::get('/list', Suppliers::class)->name('suppliers.index');
    Route::get('/edit/{id?}', EditSupplier::class)->name('supplier.edit');
    Route::get('/view/{id}', ViewSupplier::class)->name('supplier.view');
    Route::get('/export/pdf', ExportSuppliers::class)->name('suppliers.export-pdf');
});

Route::middleware('auth')->prefix('/procurement/budgets')->group(function () {
    Route::get('/list', BudgetForProcurement::class)->name('procurement-budgets.index');
    Route::get('/view/{id}', ViewBudgetForProcurement::class)->name('procurement-budgets.view');
});

Route::middleware('auth')->prefix('/requisition')->group(function () {
    Route::get('/list', Requisition::class)->name('requisition.index');
    Route::get('/edit/{id?}', EditRequisition::class)->name('requisition.edit');
    Route::get('/view/{id}', ViewRequisition::class)->name('requisition.view');
});

Route::middleware('auth')->prefix('/imprests')->group(function () {
    Route::get('/edit/{id?}', EditImprest::class)->name('imprest.edit');
});

Route::middleware('auth')->prefix('travel-requisition')->group(function () {
    Route::get('/list', ListTravelRequisitions::class)->name('travel-requisitions.index');
    Route::get('/edit/{id?}', EditTravelRequisition::class)->name('travel-requisition.edit');
    Route::get('/view/{id}', ViewTravelRequisition::class)->name('travel-requisition.view');
});

Route::middleware('auth')->prefix('travel-requisition')->group(function () {
    Route::get('director/list', ListDirectorTravelRequisitions::class)->name('director-travel-requisitions.index');
    Route::get('director/view/{id}', ShowRequisition::class)->name('director-travel-requisition.view');
});

Route::middleware('auth')->prefix('travel-requisition')->group(function () {
    Route::get('finance/list', ListAccountsTravelRequisitions::class)->name('accounts-travel-requisitions.index');
    Route::get('accounts/view/{id}', ShowTravelRequisition::class)->name('accounts-travel-requisition.view');
});

Route::middleware('auth')->prefix('/purchase-order')->group(function () {
    Route::get('/list', PurchaseOrder::class)->name('purchase-orders.index');
    Route::get('/edit/{id?}', EditPurchaseOrder::class)->name('purchase-order.edit');
    Route::get('/view/{id}', ViewPurchaseOrder::class)->name('purchase-order.view');
});
Route::middleware('auth')->prefix('/debit-notes')->group(function () {
    Route::get('/list', DebitNote::class)->name('debit-notes.index');
    Route::get('/edit/{id?}', EditDebitNote::class)->name('debit-note.edit');
    Route::get('/view/{id}', ViewDebitNote::class)->name('debit-note.view');
});
Route::middleware('auth')->prefix('/taxes')->group(function () {
    Route::get('/list', Tax::class)->name('taxes.index');
    Route::get('/edit/{id?}', EditTax::class)->name('tax.edit');
});

Route::middleware('auth')->prefix('/finance')->group(function () {

    Route::prefix('/transaction-categories')->group(function () {
        Route::get('/list', TransactionCategory::class)->name('transaction-categories.index');
        Route::get('/create', CreateTransactionCategory::class)->name('transaction-category.create');
        Route::get('/edit/{id}', EditTransactionCategory::class)->name('transaction-category.edit');
    });

    Route::prefix('/grants')->group(function () {
        Route::get('/list', Grant::class)->name('grants.index');
        Route::get('/edit/{id?}', EditGrant::class)->name('grant.edit');
        Route::get('/view/{id}', ViewGrant::class)->name('grant.view');
    });

    Route::prefix('/other-incomes')->group(function () {
        Route::get('/list', ListOtherIncomes::class)->name('other-incomes.list');
        Route::get('/edit/{id?}', EditOtherIncome::class)->name('other-income.edit');
        Route::get('/view/{id}', ViewOtherIncome::class)->name('other-income.view');
    });

    Route::prefix('/budgets')->group(function () {
        Route::get('/list', Budget::class)->name('budgets.index');
        Route::get('/edit/{id?}', EditBudget::class)->name('budget.edit');
        Route::get('/view/{id}', ViewBudget::class)->name('budget.view');
    });

    Route::prefix('/bills')->group(function () {
        Route::get('/list', Bills::class)->name('bills.index');
        Route::get('/edit/{id?}', EditBill::class)->name('bill.edit');
    });

    Route::prefix('/requisitions')->group(function () {
        Route::get('/list', RequisitionsForAccounts::class)->name('account-requisition.index');
        Route::get('/view/{id}', ViewRequisitionForAccounts::class)->name('account-requisition.view');
    });

    Route::prefix('/purchase-orders')->group(function () {
        Route::get('/list', PurchaseOrderForAccounts::class)->name('account-purchase-order.index');
        Route::get('/view/{id}', ViewPurchaseOrderForAccounts::class)->name('account-purchase-order.view');
    });

    Route::prefix('/account-types')->group(function () {
        Route::get('/list', AccountType::class)->name('account-type.index');
        Route::get('/create', CreateAccountType::class)->name('account-type.create');
        Route::get('/edit/{id}', EditAccountType::class)->name('account-type.edit');
    });

    Route::prefix('/accounts')->group(function () {
        Route::get('/list', Account::class)->name('accounts.index');
        Route::get('/edit/{id?}', EditAccount::class)->name('account.edit');
        Route::get('/show/{id}', ShowAccount::class)->name('account.show');
    });
    Route::prefix('/invoices')->group(function () {
        Route::get('/list', Invoice::class)->name('invoices.index');
        Route::get('/edit/{id?}', EditInvoice::class)->name('invoice.edit');
        Route::get('/view/{id}', ViewInvoice::class)->name('invoice.view');
    });
    Route::prefix('/payments')->group(function () {
        Route::get('/list', Payment::class)->name('payments.index');
        Route::get('/create', CreatePayment::class)->name('payment.create');
        Route::get('/edit/{id}', EditPayment::class)->name('payment.edit');
    });
    Route::prefix('/bills')->group(function () {
        Route::get('/list', Bills::class)->name('bills.index');
        Route::get('/edit/{id?}', EditBill::class)->name('bill.edit');
    });
    Route::prefix('/expenses')->group(function () {
        Route::get('/list', Expenses::class)->name('expenses.index');
        Route::get('/edit/{id?}', EditExpense::class)->name('expense.edit');
        Route::get('/view/{id?}', ViewExpense::class)->name('expense.view');
    });

    Route::prefix('/credit-notes')->group(function () {
        Route::get('/list', CreditNote::class)->name('credit-notes.index');
        Route::get('/edit/{id?}', EditCreditNote::class)->name('credit-note.edit');
        Route::get('/view/{id}', ViewCreditNote::class)->name('credit-note.view');
    });
    Route::prefix('/withholding-certificates')->group(function () {
        Route::get('/list', WithholdingCertificate::class)->name('withholding-certificates.index');
        Route::get('/edit/{id?}', EditWithholdingCertificate::class)->name('withholding-certificate.edit');
        Route::get('/view/{id}', ViewWithholdingCertificate::class)->name('withholding-certificate.view');
    });
    Route::prefix('/manual-journal')->group(function () {
        // Route::get('/list', ManualJournal::class)->name('manual-journals.index');
        Route::get('/edit/{id?}', EditManualJournal::class)->name('manual-journal.edit');
        // Route::get('/view/{id}', ViewManualJournal::class)->name('manual-journal.view');
    });
    Route::prefix('/transactions')->group(function () {
        Route::get('/list', ViewTransactions::class)->name('transactions');
        // Route::get('/create', CreateAccount::class)->name('account.create');
        // Route::get('/edit/{id}', EditAccount::class)->name('account.edit');
    });
    Route::prefix('/financial-periods')->group(function () {
        Route::get('/list', FinancialPeriods::class)->name('financial-periods.index');
        Route::get('/edit/{id?}', EditFinancialPeriod::class)->name('financial-period.edit');
        Route::get('/view/{id}', ViewFinancialPeriod::class)->name('financial-period.view');
    });
})->middleware('auth');

Route::middleware('auth')->prefix('/director')->group(function () {

    Route::prefix('/requisitions')->group(function () {
        Route::get('/list', RequisitionForDirectors::class)->name('director-requisition.index');
        Route::get('/view/{id}', ViewRequisitionForDirectors::class)->name('director-requisition.view');
    });
    Route::prefix('/purchase-orders')->group(function () {
        Route::get('/list', PurchaseOrderForDirectors::class)->name('director-purchase-orders.index');
        Route::get('/view/{id}', ViewPurchaseOrderForDirectors::class)->name('director-purchase-orders.view');
    });
    Route::prefix('/budgets')->group(function () {
        Route::get('/list', BudgetForDirectors::class)->name('director-budgets.index');
        Route::get('/view/{id}', ViewBudgetForDirectors::class)->name('director-budgets.view');
    });

    Route::prefix('/minutes')->group(function () {
        Route::get('/list', ListMinutes::class)->name('minutes.index');
        Route::get('/edit/{minute_id?}', EditMinute::class)->name('minute.edit');
        Route::get('/show/{minute_id}', ShowMinute::class)->name('minute.show');
    });

    Route::prefix('/schedules')->group(function () {
        Route::get('/list', ListSchedules::class)->name('schedules.index');
        Route::get('/edit/{schedule_id?}', EditSchedule::class)->name('schedule.edit');
        Route::get('/show/{schedule_id}', ShowSchedule::class)->name('schedule.show');
    });

    Route::prefix('/board/members')->group(function () {
        Route::get('/list', BoardMembers::class)->name('board_members.index');
        Route::get('/edit/{member_id?}', EditBoardMember::class)->name('board_member.edit');
        // Route::get('/show/{schedule_id}', ShowSchedule::class)->name('schedule.show');
    });
});
Route::middleware('auth')->prefix('/banking')->group(function () {
    Route::get('/bank-accounts/list', ListBankAccounts::class)->name('bank-accounts.list');
    Route::get('/account-transfers', ListBankAccountTransfers::class)->name('account-transfers.list');
    Route::get('/account-transfer/edit/{id?}', EditBankAccountTransfer::class)->name('account-transfer.edit');
    Route::prefix('/expenses-payments')->group(function () {
        Route::get('/list', ExpensePayments::class)->name('expenses-payments.index');
        Route::get('/edit/{id?}', EditExpensePayment::class)->name('expense-payment.edit');
        Route::get('/view/{id?}', ViewExpensePayment::class)->name('expense-payment.view');
        Route::get('/payment-vouchers', ListPaymentVouchers::class)->name('payment-vouchers.list');

    });

    Route::prefix('/cheques')->group(function () {
        Route::get('/list', ListCheques::class)->name('cheques.list');
        Route::get('/edit/{id?}', EditCheque::class)->name('cheque.edit');
        Route::get('/show/{id}', ShowCheque::class)->name('cheque.show');
    });
    Route::prefix('/account-charges')->group(function () {
        Route::get('/list', AccountCharges::class)->name('account-charges.index');
        Route::get('/edit/{id?}', EditAccountCharge::class)->name('account-charge.edit');
        Route::get('/view/{id}', ViewAccountCharge::class)->name('account-charge.view');
    });
    Route::prefix('/refunds')->group(function () {
        Route::get('/list', Refunds::class)->name('refunds.index');
        Route::get('/edit/{id?}', EditRefund::class)->name('refund.edit');
        Route::get('/view/{id}', ViewRefund::class)->name('refund.view');
    });
    Route::prefix('/bank-reconciliations')->group(function () {
        Route::get('/list', BankReconciliations::class)->name('reconciliations.index');
        Route::get('/edit/{id?}', EditBankReconciliation::class)->name('reconciliation.edit');
        Route::get('/view/{id}', ViewBankReconciliation::class)->name('reconciliation.view');
    });
})->middleware('auth');

Route::middleware('auth')->prefix('/financial-reports')->group(function () {
    Route::get('/balance-sheet', ViewBalanceSheet::class)->name('balance-sheet');
    Route::get('/{balance_sheet_id}/excel', DownloadBalanceSheetExcelController::class)->name('financial-reports.balance-sheet.excel');
    Route::get('/trial-balance', ViewTrialBalance::class)->name('trial-balance');
    Route::get('/income-statement', ViewIncomeStatement::class)->name('income-statement');
    Route::get('/cash-flow', ViewCashFlowStatement::class)->name('cash-flow');
    Route::get('/project-reports', ViewProjectReports::class)->name('project-reports');
    Route::get('/profit-and-loss', ViewProfitAndLossStatement::class)->name('profit-and-loss');
    Route::get('/donor-reports', DonorReports::class)->name('donor-reports');
    Route::get('/partner-reports', ListPartnerReports::class)->name('partner-reports');
    Route::get('/donor/{id}/view', ViewDonorAccount::class)->name('donor-account');
    Route::get('/donor/{id}/view/project/{project_id}', ShowDonorProject::class)->name('donor-account.project.view');
    Route::get('/donor/{id}/view/project/{project_id}/budget-line/{sub_project_id}', ShowDonorSubProject::class)->name('donor-account.sub-project.view');
    Route::get('/partner/{id}/view', ViewPartnerAccount::class)->name('partner-account');
})->middleware('auth');

Route::middleware('auth')->prefix('/bank-accounts')->group(function () {
    Route::get('/list', BankAccount::class)->name('bank-accounts.index');
    // Route::get('/edit/{id?}', function () {
    //     return 1;
    // })->name('bacc.edit');
    Route::get('/edit/{id?}', App\Livewire\BankAccount\EditBankAccount::class)->name('bank-account.edit');
})->middleware('auth');

Route::middleware('auth')->prefix('/payroll-settings')->group(function () {
    Route::get('/salary_structures', ListSalaryStructures::class)->name('payroll.salary-structures');
    Route::get('/salary_structures/edit/{salary_structure_id?}', EditSalaryStructure::class)->name('payroll.salary-structures.edit');

    Route::get('/salary_rules', ListSalaryRules::class)->name('payroll.salary-rules');
    Route::get('/salary_rules/edit/{salary_rule_id?}', EditSalaryRule::class)->name('payroll.salary-rules.edit');
    Route::get('/employee-rules', EditEmployeeSalaryRules::class)->name('payroll.employee-rules');

    Route::get('/nssf', EditNssfSalaryRule::class)->name('payroll.settings.nssf');
    Route::get('/paye', EditPayeSalaryRule::class)->name('payroll.settings.paye');
    Route::get('/nhif', EditNhifSalaryRule::class)->name('payroll.settings.nhif');
});

Route::middleware('auth')->prefix('/salary_payroll')->group(function () {
    Route::get('/', ListSalaryPayrolls::class)->name('payroll.salary-payrolls');
    Route::get('/payslips', ListEmployeePayslips::class)->name('payroll.payslips');
    Route::get('/edit/{salary_payroll_id?}', EditSalaryPayroll::class)->name('payroll.salary-payrolls.edit');
    Route::get('/show/{salary_payroll}', ViewSalaryPayroll::class)->name('payroll.salary-payrolls.show');
    Route::get('/{salary_payroll_id}/excel', DownloadPayrollExcelController::class)->name('payroll.salary-payrolls.excel');
    Route::get('/{salary_payroll_id}/p10/excel', DownloadP10ExcelController::class)->name('payroll.salary-payrolls.p10.excel');

    Route::get('/payslips/{payslip}/pdf', ExportSalaryPayslip::class)->name('payroll.salary-payrolls.payslips.pdf');

    Route::get('/p9s', ListAllEmployeesP9s::class)->name('payroll.salary-payrolls.p9s');
    Route::get('/p9s/{employee}', ListEmployeeP9s::class)->name('payroll.salary-payrolls.p9s.show');
    Route::get('/p9s/{employee}/{year}/pdf', ExportSalaryP9::class)->name('payroll.salary-payrolls.p9s.show.pdf');
});

Route::get('/notification', function () {
    $order = \App\Models\PurchaseOrder::find(1);

    return (new \App\Notifications\NotifySupplierPurchaseOrderDetails($order))
        ->toMail($order->supplier);
});