<?php

namespace App\Livewire\Asset;

use App\Imports\AssetsImport;
use App\Models\Account;
use App\Models\AccountType;
use App\Models\Asset;
use Carbon\Carbon;
use Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateAsset extends Component
{
    use WithFileUploads;

    public $name;

    public $description;

    public $model;

    public $purchase_date;

    public $warrenty_duration;

    public $status;

    public $purchase_amount;

    public $current_amount;

    public $depreciation_rate;

    public $current_date;

    public $accounts;

    public $account;

    public $account_type;

    public $account_types;

    public $file;

    protected $rules = [
        'depreciation_rate' => 'required|numeric|max:100',
        'name' => 'required',
        'model' => 'required',
        'purchase_date' => 'required',
        'current_date' => 'required',
        'purchase_amount' => 'required',
    ];

    protected $messages = [
        'depreciation_rate.max' => 'The depreciation rate cannot be greater than 100%.',
        'name.required' => 'This field is required',
        'model.required' => 'This field is required',
        'purchase_date.required' => 'This field is required',
        'current_date.required' => 'This field is required',
        'purchase_amount.required' => 'This field is required',
    ];

    public function mount()
    {
        $this->accounts = Account::orderBy('name')->get();
        $this->account_types = AccountType::orderBy('name')->get();
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            Log::info('Start assest saving');
            // dd($this->purchase_date);
            $purchaseDate = Carbon::parse($this->purchase_date);
            // dd($purchaseDate);
            $warrantyEndDate = $purchaseDate->addMonths($this->warrenty_duration);
            // dd($warrantyEndDate);
            Log::info('Purchase Date:'.$this->purchase_date);
            Log::info('End warrenty Date:'.$warrantyEndDate);
            Asset::create([
                'name' => $this->name,
                'description' => $this->description,
                'model' => $this->model,
                'purchase_date' => $this->purchase_date,
                'warrenty_duration' => $this->warrenty_duration,
                'warrenty_end_date' => $warrantyEndDate,
                'status' => $this->status,
                'purchase_amount' => $this->purchase_amount,
                'current_amount' => $this->current_amount,
                'depreciation_rate' => $this->depreciation_rate,
                'current_date' => $this->current_date,
                'account_id' => $this->account,
                // 'account_id' => 1,
                'account_type_id' => $this->account_type,
            ]);
            Log::info('End assest saving');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        session()->flash('message.success', ' Asset saved successfully');

        return redirect()->route('asset.list');
    }

    public function render()
    {
        return view('livewire.asset.create-asset');
    }

    public function import()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls',
        ]);

        Excel::import(new AssetsImport, $this->file->path());

        session()->flash('message', 'Assets imported successfully.');

        return redirect()->route('asset.list');
    }
}
