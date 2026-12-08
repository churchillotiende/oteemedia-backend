<?php

namespace App\Livewire\Employees\Settings;

use App\Models\Employees\Settings\PositionLevel as Model;
use DB;
use Livewire\Component;

class PositionLevel extends Component
{
    public $deleteId;

    public function render()
    {
        $position_levels = Model::query()
            ->get();

        return view('livewire.employees.settings.position-level', compact('position_levels'));
    }

    public function confirmDelete($id)
    {

        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            DB::beginTransaction();
            $job_entry_level_to_be_deleted = Model::query()->findOrFail($this->deleteId);
            $job_entry_level_to_be_deleted->delete();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect(route('position-level.list'))->with('message.success', 'Job Entry Level Deleted Successfully');
    }
}
