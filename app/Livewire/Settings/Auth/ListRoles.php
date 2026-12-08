<?php

namespace App\Livewire\Settings\Auth;

use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class ListRoles extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public ?int $recordToDelete;

    public function render()
    {
        $records = Role::query()
            ->orderByDesc('id')
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('name', 'like', "%{$this->search}%")
            )
            ->paginate(10);

        return view('livewire.settings.auth.list-roles', compact('records'));
    }

    public function selectRecordToDelete(int $id): void
    {
        $this->recordToDelete = $id;
    }

    public function cancelDeletion(): void
    {
        $this->recordToDelete = null;
    }

    public function deleteRecord()
    {
        if (! $this->recordToDelete) {
            return;
        }

        Role::where('id', $this->recordToDelete)
            ->delete();

        return redirect()->route('settings.roles')->with('message.success', 'Record deleted successfully');
    }
}
