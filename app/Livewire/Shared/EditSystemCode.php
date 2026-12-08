<?php

namespace App\Livewire\Shared;

use App\Models\Shared\SystemCode;
use DB;
use Exception;
use Livewire\Component;

class EditSystemCode extends Component
{
    public ?string $name;

    public ?SystemCode $code;

    public ?int $deleteId;

    public function mount(?int $id = null): void
    {
        $this->code = $id ? SystemCode::findOrFail($id) : new SystemCode;
        $this->name = $this->code->name ?? '';
    }

    public function render()
    {
        return view('livewire.shared.edit-system-code');
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
        ];
    }

    public function submit()
    {
        $this->validate();
        try {
            DB::beginTransaction();
            $this->code->name = $this->name;
            $this->code->save();
            DB::commit();
        } catch (Exception $e) {
            throw $e;
        }

        return redirect(route('system-codes.list'))->with('message.success', 'Budget Code added successfully');
    }
}
