<?php

namespace App\Livewire\Asset;

use App\Models\Account;
use App\Models\AccountType;
use App\Models\Asset;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class EditAsset extends Component
{
    public $name;

    public $model;

    public $purchase_date;

    public $warrenty_duration;

    public $purchase_amount;

    public $description;

    public $employee_id;

    public $status;

    public $asset;

    public $accounts;

    public $current_date;

    public $current_amount;

    public $depreciation_rate;

    public $account_type;

    public $account;

    public $account_types;

    protected $rules = [
        'depreciation_rate' => 'required|numeric|max:100',
    ];

    protected $messages = [
        'depreciation_rate.max' => 'The depreciation rate cannot be greater than 100%.',
    ];

    public function mount($id)
    {
        $this->asset = Asset::findorfail($id);
        $this->name = $this->asset->name;
        $this->model = $this->asset->model;
        $this->purchase_date = $this->asset->purchase_date;
        $this->warrenty_duration = $this->asset->warrenty_duration;
        $this->purchase_amount = $this->asset->purchase_amount;
        $this->description = $this->asset->description;
        $this->status = $this->asset->status;
        $this->current_date = $this->asset->current_date;
        $this->current_amount = $this->asset->current_amount;
        $this->depreciation_rate = $this->asset->depreciation_rate;
        $this->account_type = $this->asset->account_type_id;
        $this->account = $this->asset->account_id;
        $this->accounts = Account::orderBy('name')->get();
        $this->account_types = AccountType::orderBy('name')->get();
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            if ($this->name) {
                $this->asset->name = $this->name;
            }
            if ($this->model) {
                $this->asset->model = $this->model;
            }
            if ($this->purchase_date) {
                $this->asset->purchase_date = $this->purchase_date;
            }
            if ($this->warrenty_duration) {
                $this->asset->warrenty_duration = $this->warrenty_duration;
            }
            if ($this->purchase_amount) {
                $this->asset->purchase_amount = $this->purchase_amount;
            }
            if ($this->description) {
                $this->asset->description = $this->description;
            }
            if ($this->status) {
                $this->asset->status = $this->status;
            }
            if ($this->current_date) {
                $this->asset->current_date = $this->current_date;
            }
            if ($this->current_amount) {
                $this->asset->current_amount = $this->current_amount;
            }
            if ($this->depreciation_rate) {
                $this->asset->depreciation_rate = $this->depreciation_rate;
            }
            if ($this->account_type) {
                $this->asset->account_type_id = $this->account_type;
            }
            if ($this->account) {
                $this->asset->account_id = $this->account;
            }
            $this->asset->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        session()->flash('message.success', ' Asset updated successfully');

        return redirect()->route('asset.list');
    }

    public function render()
    {
        return view('livewire.asset.edit-asset');
    }
}
