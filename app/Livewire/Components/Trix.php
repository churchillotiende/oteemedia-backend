<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;

/**
 * https://devdojo.com/tnylea/laravel-livewire-trix-editor-component
 * https://github.com/basecamp/trix#storing-attached-files
 * https://trix-editor.org/js/attachments.js
 */
class Trix extends Component
{
    use WithFileUploads;

    public ?string $value;

    public ?string $label;

    public ?string $trixId;

    public array $photos = [];

    public function mount(?string $value = '', $label = '')
    {
        $this->value = $value;
        $this->label = $label;
        $this->trixId = 'trix-'.uniqid();
    }

    public function render()
    {
        return view('livewire.components.trix');
    }

    public function completeUpload(string $uploadedUrl, string $trixUploadCompletedEvent)
    {
        foreach ($this->photos as $photo) {
            if ($photo->getFileName() == $uploadedUrl) {
                $newFileName = $photo->store('public/photos/richtext');

                $url = Storage::url($newFileName);

                $this->dispatch($trixUploadCompletedEvent, url: $url, href: $url);
            }
        }
    }

    public function removeFile(string $name)
    {
        try {
            $name = collect(explode('/', $name))->last();

            Storage::delete("public/photos/richtext/$name");
        } catch (\Exception $e) {
            \Log::info(__METHOD__, ['error' => $e]);
        }
    }
}
