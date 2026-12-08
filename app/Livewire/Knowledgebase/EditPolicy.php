<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Department;
use App\Models\Knowledgebase\Policy;
use App\Models\Knowledgebase\PolicyMedia;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditPolicy extends Component
{
    use WithFileUploads;

    public Policy $policy;

    public ?string $title;

    public ?string $description;

    public ?int $department_id;

    public $media_path;

    public ?string $current_path;

    public int $max_size = 1024 * 256; // 256mb

    #[Computed]
    public function departments(): Collection
    {
        return Department::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    public function rules()
    {
        $max_size = 1024 * 256; // 256mb

        return [
            'title' => 'required|string',
            'description' => 'nullable|string',
            'department_id' => 'required|integer|exists:departments,id',
            'media_path' => "nullable|max:{$max_size}",
        ];
    }

    public function render()
    {
        return view('livewire.knowledgebase.edit-policy');
    }

    public function mount(?int $policy_id = null)
    {
        $this->policy = $policy_id
            ? Policy::query()->with('currentMedia', 'department')->findOrFail($policy_id)
            : new Policy;

        $this->title = $this->policy->title ?? '';
        $this->description = $this->policy->description ?? '';
        $this->department_id = $this->policy->department_id ?? -1;

        $this->current_path = $this->media_path = $this->policy->currentMedia?->path ?? '';
    }

    public function submit()
    {
        $this->validate();

        try {
            \DB::beginTransaction();

            $this->policy->title = $this->title;
            $this->policy->description = $this->description;
            $this->policy->department_id = $this->department_id;
            $this->policy->save();

            // INFO: if type is not string, then the user is uploading a new file
            if (gettype($this->media_path) != 'string') {
                $policy_media = new PolicyMedia;
                $policy_media->policy_id = $this->policy->id;
                $policy_media->path = $this->media_path?->store('public/policies/files');
                $policy_media->save();
            }

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect()->route('knowledgebase.policies')->with('message.success', 'Record saved successfully');
    }
}
