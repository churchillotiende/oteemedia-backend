<?php

namespace App\Livewire\Banks;

use App\Imports\BanksImport;
use App\Models\Bank;
use App\Models\BankBranch;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;
use Maatwebsite\Excel\Facades\Excel;

class EditBank extends Component
{
    use WithFileUploads;

    public $name;

    public $code;

    public $bank;

    public $swift;

    public $file;

    public ?array $fields;

    public function rules(): array
    {
        return [
            'name' => 'required|string',
            'code' => 'nullable|string',
            'swift' => 'nullable|string',
            'fields' => 'required|array',
            'fields.*.branch_name' => 'required|string',
            'fields.*.branch_code' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'This field is required',
            'fields.*.branch_name.required' => 'This field is required',
            // 'fields.*.branch_code.required' => 'This section needs atleast one field',
        ];
    }

    public function mount(?int $id = null): void
    {
        $this->bank = $id ? Bank::findOrFail($id) : new Bank;
        $this->name = $this->bank->name;
        $this->code = $this->bank->code;
        $this->swift = $this->bank->swift;

        $new_field = [['id' => null, 'branch_name' => '', 'branch_code' => '', 'uuid' => strval(\Str::uuid())]];

        $this->fields = count($this->bank->bankBranches) > 0
            ? $this->bank->bankBranches->map(fn (BankBranch $branch) => [
                'id' => $branch->id,
                'branch_name' => $branch->branch_name,
                'branch_code' => $branch->branch_code,
                'uuid' => strval(\Str::uuid()),
            ])->toArray() : $new_field;
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $this->bank->name = $this->name;
            $this->bank->code = $this->code;
            $this->bank->swift = $this->swift;
            $this->bank->save();
            $this->bank->bankBranches()->delete();
            $this->bank->bankBranches()->createMany($this->fields);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            throw $th;
        }

        return redirect(route('banks.index'))->with('message.success', 'Record saved successfully');
    }

    public function render()
    {
        return view('livewire.banks.edit-bank');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'branch_name' => '', 'branch_code' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);
    }

    // public function updated($propertyName)
    // {
    //     if ($propertyName === 'branch_name') {
    //         $branch = Branch::where('name', $this->branch_name)->first();

    //         if ($branch) {
    //             $this->branch_code = $branch->code;
    //         } else {
    //             $this->branch_code = null;
    //         }
    //     }
    // }

    public function import()
    {
        $this->validate([
            'file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new BanksImport, $this->file->path());

        session()->flash('message', 'Banks imported successfully.');

        return redirect()->route('banks.index');
    }
}
