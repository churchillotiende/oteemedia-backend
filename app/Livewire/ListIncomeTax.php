<?php

namespace App\Livewire;

use App\Models\IncomeTax;
use Livewire\Component;

class ListIncomeTax extends Component
{
    public $search;

    public $deleteId;

    public function render()
    {

        $records = IncomeTax::query()
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.list-income-tax', compact('records'));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete($id)
    {
        $record = IncomeTax::findOrFail($id);
        $record->delete();

        return redirect(route('income-taxes'))->with('Payee Record Deleted Successfully');
    }
}
