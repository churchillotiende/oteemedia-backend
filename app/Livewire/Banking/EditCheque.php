<?php

namespace App\Livewire\Banking;

use App\Models\Banking\Cheque;
use App\Models\Media;
use App\Models\Mediable;
use App\Models\Payment;
use DB;
use Exception;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;
use Str;

class EditCheque extends Component
{
    use WithFileUploads;

    public ?Cheque $cheque;

    public ?string $title;

    public ?string $description;

    public ?int $payment_id;

    public ?array $media;

    public ?Collection $references;

    #[Computed()]
    public function paymentReferences()
    {
        $paymentReferences = Payment::query()
            ->select('id', 'cheque_number')
            ->get();

        return $paymentReferences;
    }

    public function new_media(): array
    {
        return ['id' => null, 'current_path' => null, 'path' => null, 'name' => '', 'uuid' => strval(Str::uuid())];
    }

    public function rules()
    {
        return [
            'title' => 'required|string',
            'payment_id' => 'required|integer',
        ];
    }

    public function mount(?int $id = null)
    {
        $this->cheque = $id ? Cheque::query()->findOrFail($id) : new Cheque;
        $this->description = $this->cheque->description ?? '';
        $this->title = $this->cheque->title;
        $this->payment_id = $this->cheque->payment_id;
        $this->references = $this->paymentReferences();
        $this->media =
            count($this->cheque->mediables) > 0
                ? $this->cheque->mediables
                    ->map(
                        fn (Mediable $mediable) => [
                            'id' => $mediable->id,
                            'uuid' => strval(Str::uuid()),
                            'name' => $mediable->media->name,
                            'current_path' => $mediable->media->path,
                            'path' => null,
                        ],
                    )
                    ->toArray()
                : [$this->new_media()];
    }

    public function render()
    {
        return view('livewire.banking.edit-cheque');
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();

            $this->cheque->title = $this->title;
            $this->cheque->description = $this->description;
            $this->cheque->payment_id = $this->payment_id;
            $this->cheque->save();

            $added_media = [];

            foreach ($this->media as $field) {
                $old_path = $field['current_path'];

                /** @var Mediable $mediable */
                $mediable = $field['id'] ? Mediable::query()->findOrFail($field['id']) : new Mediable;
                $media = $mediable->media ?? new Media;

                $media->name = $field['name'];
                $media->path = $field['path']?->store('/public/media/files') ?? $old_path;
                $media->save();

                $mediable->media_id = $media->id;
                $mediable->mediable_id = $this->cheque->id;
                $mediable->mediable_type = Cheque::class;
                $mediable->save();

                if (! empty($old_path && $media->path != $old_path)) {
                    Storage::delete($old_path);
                }

                $added_media[] = $mediable->id;
            }

            Mediable::query()
                ->where('mediable_type', Cheque::class)
                ->where('mediable_id', $this->cheque->id)
                ->whereNotIn('id', $added_media)
                ->get()
                ->each->delete();

            DB::commit();
        } catch (Exception $e) {
            throw $e;
        }

        return redirect(route('cheques.list'))->with('message.success', 'Cheque Saved Succssfully');
    }

    public function addMedia(): void
    {
        $this->media[] = $this->new_media();
    }

    public function removeMedia(int $id): void
    {
        array_splice($this->media, $id, 1);
    }
}
