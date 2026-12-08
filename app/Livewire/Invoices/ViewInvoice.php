<?php

namespace App\Livewire\Invoices;

use App\Models\Account;
use App\Models\Client;
use App\Models\Donor;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Shared\CurrencyConversionRate;
use App\Models\Shared\SystemCode;
use App\Models\Tax;
use App\Services\Shared\FinancialPeriodService;
use App\Services\Shared\TransactionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Rap2hpoutre\FastExcel\FastExcel;

class ViewInvoice extends Component
{
    public $clients = [];

    public $fields = [];

    public $taxes = [];

    public $bankAccounts = [];

    public $client_id;

    public $reference_number;

    public $invoice_date;

    public $due_date;

    public $tax;

    public $currency;

    public $exchange_rate;

    public $title;

    public $subtotal = 0;

    public $tax_amount = 0;

    public $total = 0;

    public $bank_account_id;

    public $credit_period;

    public $terms;

    public $generated_by;

    public $status = 'pending';

    public $invoice;

    public $invoiceId;

    public $showModal = false;

    public ?array $items;

    public $payment_reference;

    public $payment_date;

    public $payment_method;

    public $amount;

    public $receipt_no;

    public $payable_type;

    public $payable_id;

    public $notes;

    public $outstanding;

    public $deleteId;

    public ?bool $checkbox;

    public $withholdingPercent;

    public ?int $accountId;

    public ?Collection $accounts;

    public ?int $debitaccountId;

    public int $sub_project_id;

    public ?int $project_id;

    public ?Collection $projects;

    public ?Collection $subProjects;

    public ?int $donor_id;

    public ?Collection $donors;

    public ?int $approved_by = null;

    public ?array $types;

    public ?string $type;

    public ?Collection $conversionRates;

    public ?int $currency_conversion_rate_id;

    public ?string $class;

    public ?string $name;

    public ?int $system_code_id;

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public ?Collection $approvers;

    public ?Collection $codes;

    public function approvers()
    {
        $approvers = Employee::query()->select('id', 'name', 'surname')->get();

        return $approvers;
    }

    public function delete()
    {
        try {
            // TODO::Edit invoice status when deleting payment
            DB::beginTransaction();
            $payment = Payment::findOrFail($this->deleteId);
            $invoice = Invoice::findOrFail($payment->payable_id);

            $payment->delete();

            if ($invoice->paid() >= $invoice->total) {
                Invoice::where('id', $invoice->id)->update([
                    'status' => 'PAID',
                ]);
            }
            if ($invoice->paid() < $invoice->total && $invoice->paid() > 0) {
                Invoice::where('id', $invoice->id)->update([
                    'status' => 'PARTIALY-PAID',
                ]);
            }
            if ($invoice->paid() == 0) {
                Invoice::where('id', $invoice->id)->update([
                    'status' => 'UNPAID',
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()
            ->route('invoice.view', $this->invoice->id)
            ->with('message.success', 'Payment has beeen deleted successfully');
    }

    public function toggleCheckbox()
    {
        $this->checkbox != $this->checkbox;
    }

    public function mount($id)
    {
        $this->invoice = Invoice::findOrFail($id);
        $this->debitaccountId = -1;

        $this->bankAccounts = Account::query()
            ->where('account_type', 'Bank')
            ->get();
        $this->clients = Client::all();
        $this->taxes = Tax::all();

        $this->accounts = Account::query()
            // ->whereIn('account_type', ['Expense', 'Other Current Asset', 'Accounts Receivable', 'Current Asset', 'Non Current Asset'])
            ->select('id', 'name')
            ->get();

        // $this->invoice = Invoice::findOrFail($id);
        $this->invoiceId = $this->invoice->id;
        $this->reference_number = $this->invoice->reference_number;
        $this->invoice_date = $this->invoice->invoice_date;
        $this->due_date = $this->invoice->due_date;
        $this->tax = $this->invoice->tax;
        $this->currency = $this->invoice->currency;
        $this->exchange_rate = $this->invoice->exchange_rate;
        $this->title = $this->invoice->title;
        $this->subtotal = $this->invoice->subtotal;
        $this->tax_amount = $this->invoice->tax_amount;
        $this->total = $this->invoice->total;
        $this->bank_account_id = $this->invoice->bank_account_id;
        $this->credit_period = $this->invoice->credit_period;
        $this->terms = $this->invoice->terms;
        $this->amount = $this->invoice->total - $this->invoice->paid();
        $this->accountId = $this->invoice->bank_account_id;
        $this->donor_id = $this->invoice->donor_id ?? -1;
        $this->project_id = $this->invoice->project_id ?? -1;
        $this->sub_project_id = $this->invoice->sub_project_id ?? -1;
        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
        $this->donors = $this->getDonors();
        $this->approvers = $this->approvers();
        $this->currency_conversion_rate_id = $this->invoice->currency_conversion_rate_id ?? -1;
        $this->name = $this->invoice->name ?? '';
        $this->class = $this->invoice->class;
        $this->type = $this->invoice->type ?? '';
        $this->system_code_id = $this->invoice->system_code_id ?? -1;
        $this->getDetails();
    }

    public function getDonors()
    {
        $donors = Donor::query()
            ->whereHas('transactions')
            ->get();

        return $donors;
    }

    public function getDetails()
    {
        $types = [
            'Cheque',
            'Deposit',
        ];

        $this->types = $types;
        $conversionRates = CurrencyConversionRate::query()
            ->select('currency_from', 'currency_from', 'conversion_rate', 'id')
            ->get();

        $this->conversionRates = $conversionRates;
        $codes = SystemCode::query()->get();
        $this->codes = $codes;

    }

    public function render()
    {
        return view('livewire.invoices.view-invoice');
    }

    public function rules()
    {
        // Fetch the bank account balance
        $bankAccount = Account::query()->findOrFail($this->accountId);

        $balance = $this->invoice->total - $this->invoice->paid() - $this->invoice->withheldAmount();

        return [
            'amount' => [
                'required',
                'numeric',
                'max:'.$balance,
                'max:'.$bankAccount->opening_balance,
            ],
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'donor_id' => 'required|integer',
            'project_id' => 'required|integer',
            'sub_project_id' => 'required|integer',
            'approved_by' => 'required|integer',
        ];
    }

    public function calculateWithHoldingTax()
    {
        $withHoldingTax = floatval($this->withholdingPercent / 100) * $this->amount;

        return $withHoldingTax;
    }

    public function calculateAmountPaid()
    {
        $amountPaid = $this->amount - $this->calculateWithHoldingTax();

        return $amountPaid;
    }

    public function payInvoice()
    {
        // Initialize the services here instead of as properties
        $financialPeriodService = app(FinancialPeriodService::class);
        $transactionService = app(TransactionService::class);
        $balance = $this->invoice->total - $this->invoice->paid() - $this->invoice->withheldAmount();
        $this->validate();

        try {
            DB::beginTransaction();
            $count = Payment::withTrashed()->count();
            $rno = $count + 1;
            $this->payment_reference = 'PN'.$rno;

            $result = $this->invoice->payment()->create([
                'reference_number' => $this->payment_reference,
                'payment_date' => $this->payment_date,
                'payment_method' => $this->payment_method,
                'amount' => $this->amount,
                'receipt_no' => 'RECNO'.$rno,
                'payable_type' => Payment::INVOICE,
                'payable_id' => $this->invoice->id,
                'notes' => $this->notes,
                'cheque_number' => 'CHQ0'.$rno,
                'user_id' => auth()->user()->id,
                'withholding_tax' => $this->calculateWithHoldingTax(),
                'amount_paid' => $this->calculateAmountPaid(),
                'donor_id' => $this->donor_id,
                'project_id' => $this->project_id,
                'sub_project_id' => $this->sub_project_id >= 1 ? $this->sub_project_id : null,

            ]);

            if ($financialPeriodService->isDateInOpenPeriod($this->payment_date)) {
                $transactionService->postTransaction($result, $this->accountId, $this->debitaccountId, $result->amount, 'payment', $this->invoice->supplier_id, $this->approved_by, $this->project_id >= 1 ? $this->project_id : null, $this->donor_id, $this->sub_project_id >= 1 ? $this->sub_project_id : null, $this->type,
                    $this->notes,
                    $this->name,
                    $this->class,
                    $this->currency_conversion_rate_id, $this->system_code_id);
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }

            $balance = floatval($this->invoice->total - $this->invoice->withheldAmount());

            if ($this->invoice->paid() >= $balance) {
                Invoice::where('id', $this->invoice->id)->update([
                    'status' => 'PAID',
                ]);
            }

            if ($this->invoice->paid() < $balance) {
                Invoice::where('id', $this->invoice->id)->update([
                    'status' => 'PARTIALY-PAID',
                ]);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }

        // return redirect()->back()->with('message.success', 'Payment received successfully.');
        return redirect()
            ->route('invoice.view', $this->invoice->id)
            ->with('message.success', 'Payment received successfully.');
    }

    public function printInvoice($id)
    {
        $pdfContent = Pdf::loadView('livewire.printables.invoice', [
            'invoice' => $this->invoice,
        ])->output();

        return response()->streamDownload(fn () => print $pdfContent, 'Invoice'.$this->invoice->id.'.pdf');
    }

    public function exportExcel($paymentId)
    {
        $payment = $this->getPayment($paymentId);

        $formattedData = [

            'REFERENCE NUMBER' => $payment->reference_number,
            'RECEIPT NUMBER' => $payment->receipt_no,
            'TOTAL AMOUNT' => $payment->amount,
            'WITHHELD AMOUNT' => $payment->withholding_tax,
            'AMOUNT PAID' => $payment->amount_paid,
            'PAYMENT DATE' => $payment->payment_date,
            'NOTES' => $payment->notes,
        ];

        $filePath = storage_path('invoice-payment.xlsx');

        (new FastExcel($formattedData))->export($filePath);

        return response()->download($filePath, 'Payment.xlsx');
    }

    public function exportPdf($paymentId)
    {
        $payment = $this->getPayment($paymentId);

        $pdfContent = Pdf::loadView('livewire.printables.invoice-payment', [
            'payment' => $payment,
        ])->output();

        return response()->streamDownload(
            fn () => print $pdfContent,
            'Invoice Payment.pdf'
        );
    }

    public function getPayment($paymentId)
    {
        $payment = Payment::query()->findOrFail($paymentId);

        return $payment;
    }
}
