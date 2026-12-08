<?php

namespace App\Livewire\Client;

use App\Models\Account;
use App\Models\Client;
use App\Models\Country;
use App\Models\Invoice;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateClient extends Component
{
    public $name;

    public $contact_person;

    public $phone_number;

    public $email;

    public $country_id;

    public $address;

    public $tax_id;

    public $is_tax_exempted;

    public $opening_balance;

    public $opening_balance_date;

    public $notes;

    public $countries = [];

    public $accounts = [];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'contact_person' => ['nullable', 'string'],
            'phone_number' => ['required', 'numeric'],
            'email' => ['required', 'email'],
            'country_id' => ['nullable'],
            'address' => ['nullable'],
            'tax_id' => ['nullable'],
            'is_tax_exempted' => ['boolean'],
            'opening_balance' => ['integer'],
            'opening_balance_date' => ['nullable', 'date'],
            'notes' => ['nullable'],
            'account_id' => ['required'],
        ];
    }

    public function mount()
    {
        $this->countries = Country::all();
        $this->accounts = Account::where('account_type', 'Income')->get();
    }

    public function render()
    {
        return view('livewire.client.create-client');
    }

    public function store()
    {
        // $data = $this->validate([
        //     'name' => 'required|string',
        //     'contact_person' => 'nullable|string',
        //     'phone_number' => 'required',
        //     'email' => 'required|email',
        //     'country_id' => 'nullable',
        //     'address' => 'nullable',
        //     'tax_id' => 'nullable',
        //     'is_tax_exempted' => 'boolean',
        //     'opening_balance' => 'integer',
        //     'opening_balance_date' => 'nullable|date',
        //     'notes' => 'nullable',

        // ]);

        // try {
        //     DB::beginTransaction();
        $client = Client::create([
            'name' => $this->name,
            'contact_person' => $this->contact_person,
            'phone_number' => $this->phone_number,
            'email' => $this->email,
            'country_id' => $this->country_id,
            'address' => $this->address,
            'tax_id' => $this->tax_id,
            'is_tax_exempted' => $this->is_tax_exempted,
            'opening_balance' => $this->opening_balance,
            'opening_balance_date' => $this->opening_balance_date,
            'notes' => $this->notes,
        ]);

        if ($this->opening_balance > 0) {
            $count = Invoice::withTrashed()->count();
            $rno = $count + 1;
            $reference_number = 'INV0'.$rno;
            $invoice_data = [
                'client_id' => $client->id,
                'reference_number' => $reference_number,
                'invoice_date' => $this->opening_balance_date,
                'due_date' => $this->opening_balance_date,
                'tax',
                'tax_type',
                'currency',
                'exchange_rate' => 1,
                'title' => $client->name.'Account Opening Balance of '.$this->opening_balance,
                'subtotal' => $this->opening_balance,
                'tax_amount',
                'total' => $this->opening_balance,
                'bank_account_id',
                'credit_period',
                'terms',
                'generated_by',
                'status',

                // 'invoicedate' => $open_balance_date,
                // 'invoiceduedate' => $open_balance_date,
                // 'subtotal' => $open_balance,
                // 'total' => $open_balance,
                // 'notes' => $note,
                // 'customer_id' => $result->id,
                // 'user_id' => $user_id,
                // 'ins' => $result->ins,
                // 'account_id' => $result->sale_account_id
            ];

            Invoice::create($invoice_data);
        }

        //     DB::commit();
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        // }

        return redirect()->route('clients.index')->with('message.success', 'Client created successfully!');
    }
}
