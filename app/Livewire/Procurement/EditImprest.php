<?php

namespace App\Livewire\Procurement;

use App\Models\Donor;
use App\Models\FinancialPeriod;
use App\Models\Procurement\Imprest;
use App\Models\Requisition\RequisitionMedia;
use App\Models\RequisitionItem;
use App\Models\User;
use App\Notifications\RequisitionCreated;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;

class EditImprest extends Component
{
    use WithFileUploads;

    public ?Imprest $imprest;

    public ?string $imprestId;

    public ?string $requested_by;

    public ?string $date;

    public ?string $expected_delivery_date;

    public ?string $notes = '';

    public ?array $fields;

    public ?array $new_field;

    public ?string $reference_no;

    public ?float $total;

    public ?string $current_path;

    public ?string $media_name;

    public $media_path;

    public ?array $media;

    public ?int $max_size = 1024 * 256;

    public ?Collection $donorAccounts;

    public ?int $donor_id;

    public ?string $title;

    public function donorAccounts(): Collection
    {
        return Donor::query()
            ->select('id', 'name')
            ->get();
    }

    public function rules(): array
    {
        return [
            'date' => 'required|date',
            'expected_delivery_date' => 'nullable|date|after_or_equal:date',
            'donor_id' => 'required|int',
            'title' => 'required|string',
            'fields' => 'required|array',
            'fields.*.item' => 'required|string',
            'fields.*.description' => 'nullable|string',
            'fields.*.quantity' => 'required|numeric',
            'fields.*.market_rate' => 'nullable|numeric',
            'media' => 'nullable|array',
            'media.*.name' => 'required|string',
            'media.*.current_path' => 'nullable|string',
            'media.*.path' => 'required_without:current_path|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'This field is required',
            'priority.required' => 'This field is required',
            'fields.*.item.required' => 'The field item is required',
            'fields.*.quantity.required' => 'The field quantity is required',
        ];
    }

    public function new_media(): array
    {
        return ['id' => null, 'current_path' => null, 'path' => null, 'name' => '', 'uuid' => strval(Str::uuid())];
    }

    public function mount(?int $id = null): void
    {
        $this->imprest = $id ? Imprest::findOrFail($id) : new Imprest;
        $this->date = $this->imprest->date;
        $this->expected_delivery_date = $this->imprest->expected_delivery_date;
        $this->notes = $this->imprest->notes;
        $this->total = $this->imprest->total;
        $this->donorAccounts = $this->donorAccounts();
        $this->donor_id = $this->imprest->donor_id ?? -1;
        $this->title = $this->imprest->title ?? '';

        $this->new_field = ['id' => null, 'item' => '', 'description' => '', 'quantity' => 0, 'market_rate' => 0, 'amount' => 0, 'uuid' => strval(Str::uuid())];

        $this->fields =
            count($this->imprest->items) > 0
            ? $this->imprest->items
                ->map(
                    fn (RequisitionItem $item) => [
                        'id' => $item->id,
                        'item' => $item->item,
                        'description' => $item->description,
                        'quantity' => $item->quantity,
                        'market_rate' => $item->market_rate,
                        'amount' => $item->amount,
                        'uuid' => strval(Str::uuid()),
                    ],
                )
                ->toArray()
            : [$this->new_field];

        $this->media =
            count($this->imprest->items) > 0
            ? $this->imprest->media->map(fn (RequisitionMedia $media) => [
                'id' => $media->id,
                'uuid' => strval(Str::uuid()),
                'name' => $media->name,
                'current_path' => $media->path,
                'path' => null,
            ])->toArray() : [$this->new_media()];

        $this->current_path = $this->media_path = $this->imprest->currentMedia?->path ?? '';
        $this->media_name = $this->imprest->currentMedia?->name ?? '';
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $count = Imprest::withTrashed()->count();
            $imrn = $count + 1;
            $this->reference_no = 'IMPN0'.$imrn;
            $this->imprest->requested_by = auth()->user()->id;
            $this->imprest->reference_no ??= $this->reference_no;
            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                $this->imprest->date = $this->date;
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }
            $this->imprest->expected_delivery_date = $this->expected_delivery_date;
            $this->imprest->notes = $this->notes;
            $this->imprest->total = $this->total;
            $this->imprest->priority = 'High';
            $this->imprest->user_id = auth()->user()->id;
            $this->imprest->donor_id = $this->donor_id;
            $this->imprest->title = $this->title;
            $this->imprest->save();
            $this->imprest->items()->delete();
            $this->imprest->items()->createMany($this->fields);

            $added_media = [];
            foreach ($this->media as $field) {
                $old_path = $field['current_path'];

                /** @var RequisitionMedia $media */
                $media = $field['id']
                    ? RequisitionMedia::query()->findOrFail($field['id'])
                    : new RequisitionMedia;
                $media->imprest_id = $this->imprest->id;
                $media->name = $field['name'];
                $media->path = $field['path']?->store('/public/imprests/files') ?? $old_path;
                $media->save();

                // If the existing image as been replaced, delete it
                if (! empty($old_path) && $media->path != $old_path) {
                    Storage::delete($old_path);
                }

                $added_media[] = $media->id;
            }

            // To also delete the media through model events
            RequisitionMedia::query()
                ->where('imprest_id', $this->imprest->id)
                ->whereNotIn('id', $added_media)
                ->get()
                ->each
                ->delete();

            // User::permission(['imprests.update', 'imprests.view', 'imprests.approve'])
            //     ->get()
            //     ->each(function (User $user) {
            //         $user->notify(new RequisitionCreated($this->imprest));
            //     });

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('requisition.index')->with('message.success', 'imprest has been saved successfully');
    }

    public function render()
    {
        return view('livewire.procurement.edit-imprest');
    }

    public function addField(): void
    {
        $this->fields[] = ['id' => null, 'item' => '', 'description' => '', 'quantity' => 0, 'market_rate' => 0, 'amount' => 0, 'uuid' => strval(Str::uuid())];
    }

    public function removeField(int $id): void
    {
        array_splice($this->fields, $id, 1);

        $this->calculate_totals();
    }

    public function addMedia(): void
    {
        $this->media[] = $this->new_media();
    }

    public function removeMedia(int $id): void
    {
        array_splice($this->media, $id, 1);
    }

    public function updated($property)
    {
        if (preg_match("/^fields\.(\d+)\.[a-zA-Z]+$/", $property, $matches)) {
            $index = $matches[1];
            $this->fields[$index]['quantity'] = empty($this->fields[$index]['quantity']) ? 0 : intval($this->fields[$index]['quantity']);
            $this->fields[$index]['market_rate'] = empty($this->fields[$index]['market_rate']) ? 0 : intval($this->fields[$index]['market_rate']);

            $this->fields[$index]['amount'] = $this->fields[$index]['quantity'] * $this->fields[$index]['market_rate'];
        }

        $this->calculate_totals();
    }

    public function calculate_totals()
    {
        $sum = 0;
        foreach ($this->fields as $field) {
            $field['sub_total'] = (int) $field['quantity'] * (int) $field['market_rate'];
            $sum += $field['sub_total'];
        }
        $this->total = $sum;
    }
}
