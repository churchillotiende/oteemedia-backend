<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\KnowledgebaseCategory;
use Livewire\Component;

class EditKnowledgebaseCategory extends Component
{
    public ?KnowledgebaseCategory $category;

    public ?string $name;

    public array $rules = [
        'name' => 'required|max:255',
    ];

    public function mount(?int $category_id = null)
    {
        $this->category = $category_id
            ? KnowledgebaseCategory::query()->findOrFail($category_id)
            : new KnowledgebaseCategory;

        $this->name = $this->category->name;
    }

    public function render()
    {
        return view('livewire.knowledgebase.edit-knowledgebase-category');
    }

    public function submit()
    {
        $this->validate();

        $this->category->name = $this->name;
        $this->category->save();

        return redirect()->route('knowledgebase.categories')->with('message.success', 'Record saved successfully');
    }
}
