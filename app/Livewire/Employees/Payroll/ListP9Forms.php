<?php

namespace App\Livewire\Employees\Payroll;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ListP9Forms extends Component
{
    use WithPagination;

    #[Url]
    public ?string $search;

    public function render()
    {
        $users = Employee::query()
            ->orderByDesc('id')
            ->whereNull('deactivated_at')
            ->when(! empty($this->search), fn (Builder $q) => $q->where('emp_id', 'like', "%{$this->search}%"))
            ->paginate(10);

        return view('livewire.employees.payroll.list-p9-forms', compact('users'));
    }
}
