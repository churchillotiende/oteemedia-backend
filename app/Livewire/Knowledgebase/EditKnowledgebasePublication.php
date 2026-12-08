<?php

namespace App\Livewire\Knowledgebase;

use App\Models\Knowledgebase\KnowledgebasePublication;
use App\Models\Knowledgebase\KnowledgebasePublicationMedia;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditKnowledgebasePublication extends Component
{
    use WithFileUploads;

    public ?KnowledgebasePublication $publication;

    public ?string $title;

    public ?string $description;

    public ?array $media;

    public function rules(): array
    {
        $max_size = 1024 * 256; // 256mb

        return [
            'title' => 'required|string',
            'description' => 'nullable|string',

            'media' => 'nullable|array',
            'media.*.value' => "nullable|max:{$max_size}",
        ];
    }

    public function new_field(): array
    {

        return ['id' => null, 'name' => '', 'value' => '', 'path' => '', 'uuid' => strval(\Str::uuid())];
    }

    public function mount(?int $publication_id = null)
    {
        $this->publication = $publication_id
            ? KnowledgebasePublication::query()->findOrFail($publication_id)
            : new KnowledgebasePublication;

        $this->title = $this->publication->title ?? '';
        $this->description = $this->publication->description ?? '';
        $this->media = count($this->publication->media) > 0
            ? $this->publication->media->map(fn (KnowledgebasePublicationMedia $media) => [
                'id' => $media->id,
                'uuid' => strval(\Str::uuid()),
                'path' => $media->path,
                'value' => $media->path,
            ])->toArray()
            : [$this->new_field()];
    }

    public function render()
    {
        return view('livewire.knowledgebase.edit-knowledgebase-publication');
    }

    public function addField()
    {
        $this->media[] = $this->new_field();
    }

    public function removeField($id)
    {
        array_splice($this->media, $id, 1);
    }

    public function submit()
    {
        $this->validate();

        try {
            \DB::beginTransaction();

            $this->publication->title = $this->title;
            $this->publication->description = $this->description;
            $this->publication->save();

            $added_media = [];
            foreach ($this->media as $media) {
                $knowledgebase_media = $media['id']
                    ? KnowledgebasePublicationMedia::query()->findOrFail($media['id'])
                    : new KnowledgebasePublicationMedia;
                $knowledgebase_media->knowledgebase_publication_id = $this->publication->id;
                $knowledgebase_media->path = gettype($media['value']) == 'string'
                    ? $media['value']
                    : $media['value']?->store('public/knowledgebase/files');
                $knowledgebase_media->save();

                $added_media[] = $knowledgebase_media->id;
            }

            KnowledgebasePublicationMedia::query()
                ->where('knowledgebase_publication_id', $this->publication->id)
                ->whereNotIn('id', $added_media)
                ->delete();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return redirect()->route('knowledgebase.publications')->with('message.success', 'Record saved successfully');
    }
}
