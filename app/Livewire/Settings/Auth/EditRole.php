<?php

namespace App\Livewire\Settings\Auth;

use App\Models\User;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class EditRole extends Component
{
    public ?Role $role;

    public ?array $role_users;

    public ?array $permission_groupings;

    public ?string $name;

    public function rules(): array
    {
        return [
            'name' => 'required|string',
        ];
    }

    public function mount(?int $role_id = null)
    {
        $this->role = $role_id
            ? Role::findOrFail($role_id)
            : new Role;

        $current_permissions = $role_id
            ? $this->role->permissions->pluck('name')->toArray()
            : [];

        $this->role_users = User::query()
            ->with('roles')
            ->orderBy('first_name')
            ->orderBy('surname')
            ->whereDoesntHave('partner')
            ->whereDoesntHave('donor')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'value' => $role_id ? $user->hasRole($this->role->name) : false,
            ])->toArray();

        $this->permission_groupings = Permission::query()
            ->select(\DB::raw('SUBSTRING_INDEX(name, ".", 1) as grouping_name'))
            ->groupBy(\DB::raw('SUBSTRING_INDEX(name, ".", 1)'))
            ->orderBy(\DB::raw('SUBSTRING_INDEX(name, ".", 1)'))
            ->get()
            ->map(function (Permission $permission) use ($current_permissions) {
                $permission = (object) $permission->toArray();

                return [
                    'grouping_name' => str_replace('_', ' ', $permission->grouping_name),
                    // INFO: The order is important and is counted on in the UI and saving code
                    'permissions' => [
                        ['name' => "{$permission->grouping_name}.view", 'value' => in_array("{$permission->grouping_name}.view", $current_permissions)],
                        ['name' => "{$permission->grouping_name}.create", 'value' => in_array("{$permission->grouping_name}.create", $current_permissions)],
                        ['name' => "{$permission->grouping_name}.update", 'value' => in_array("{$permission->grouping_name}.update", $current_permissions)],
                        ['name' => "{$permission->grouping_name}.delete", 'value' => in_array("{$permission->grouping_name}.delete", $current_permissions)],
                        ['name' => "{$permission->grouping_name}.import", 'value' => in_array("{$permission->grouping_name}.import", $current_permissions)],
                        ['name' => "{$permission->grouping_name}.export", 'value' => in_array("{$permission->grouping_name}.export", $current_permissions)],
                        ['name' => "{$permission->grouping_name}.approve", 'value' => in_array("{$permission->grouping_name}.approve", $current_permissions)],
                    ],
                ];
            })
            ->toArray();

        $this->name = $this->role->name;
    }

    public function render()
    {
        return view('livewire.settings.auth.edit-role');
    }

    public function submit()
    {
        $this->validate();

        try {
            \DB::beginTransaction();
            $this->role->name = $this->name;
            $this->role->save();

            $permissions = [];
            foreach ($this->permission_groupings as $permission_grouping) {
                foreach ($permission_grouping['permissions'] as $permission) {
                    // If the permission value is truthy, add the name to the array
                    if ($permission['value']) {
                        $permissions[] = $permission['name'];
                    }
                }
            }

            // Now sync. laravel-permissions will clear orphans
            $this->role->syncPermissions($permissions);

            foreach ($this->role_users as $role_user) {
                $user = User::query()->select('id', 'email')
                    ->findOrFail($role_user['id']);

                if (! $user->hasRole($this->role->name) && $role_user['value']) {
                    $user->assignRole($this->role->name);
                } elseif ($user->hasRole($this->role->name) && ! $role_user['value']) {
                    $user->removeRole($this->role->name);
                }
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect()->route('settings.roles')->with('message.success', 'Record saved successfully');
    }
}
