<?php

namespace App\Livewire\Requisitions;

use App\Models\Donor;
use App\Models\FinancialPeriod;
use App\Models\Project;
use App\Models\Projects\SubProject;
use App\Models\Requisition;
use App\Models\Requisition\RequisitionMedia;
use App\Models\RequisitionItem;
use App\Models\Sellable;
use App\Models\Supplier;
use App\Models\User;
use App\Notifications\RequisitionCreated;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;

class EditRequisition extends Component
{
    use WithFileUploads;

    public ?Requisition $requisition;

    public ?string $requisitionId;

    public ?string $requested_by;

    public ?string $date;

    public ?string $expected_delivery_date;

    public ?string $notes = '';

    public ?array $fields;

    public ?array $new_field;

    public ?string $reference_no;

    public ?float $total;

    public ?string $current_path;

    public ?array $media;

    public ?int $max_size = 1024 * 256;

    public ?Collection $donorAccounts;

    public ?int $donor_id;

    public ?Collection $projects;

    public ?Collection $subProjects;

    public ?int $project_id;

    public ?int $sub_project_id;

    #[Computed()]
    public function sellables(): Collection
    {
        return Sellable::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    #[Computed()]
    public function suppliers(): Collection
    {
        return Supplier::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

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
            'donor_id' => 'required|integer',
            'expected_delivery_date' => 'nullable|date|after_or_equal:date',
            'fields' => 'required|array',
            'fields.*.item' => 'required|string',
            'fields.*.description' => 'nullable|string',
            'fields.*.quantity' => 'required|numeric',
            'fields.*.market_rate' => 'nullable|numeric',
            'media' => 'nullable|array',
            'media.*.name' => 'required|string',
            'media.*.current_path' => 'nullable|string',
            'media.*.path' => 'required_without:current_path|max:4096',
            'project_id' => 'required|integer',
            'sub_project_id' => 'nullable|integer',
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'This field is required',
            'priority.required' => 'This field is required',
            // 'fields.*.item.required' => 'The field item is required',
            // 'fields.*.quantity.required' => 'The field quantity is required',
        ];
    }

    public function new_media(): array
    {
        return ['id' => -1, 'current_path' => null, 'path' => null, 'name' => '', 'uuid' => strval(Str::uuid())];
    }

    public function mount(?int $id = null): void
    {
        $this->donorAccounts = $this->donorAccounts();
        $this->requisition = $id ? Requisition::findOrFail($id) : new Requisition;
        $this->date = $this->requisition->date;
        $this->expected_delivery_date = $this->requisition->expected_delivery_date;
        $this->notes = $this->requisition->notes;
        $this->total = $this->requisition->total;
        $this->donor_id = $this->requisition->donor_id ?? -1;
        $this->project_id = $this->requisition->project_id ?? -1;
        $this->sub_project_id = $this->requisition->sub_project_id ?? -1;

        $this->new_field = ['id' => null, 'item' => '', 'description' => '', 'quantity' => 0, 'market_rate' => 0, 'amount' => 0, 'uuid' => strval(Str::uuid())];

        $this->fields =
            count($this->requisition->items) > 0
            ? $this->requisition->items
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
            count($this->requisition->items) > 0
            ? $this->requisition->media->map(fn (RequisitionMedia $media) => [
                'id' => $media->id,
                'uuid' => strval(Str::uuid()),
                'name' => $media->name,
                'current_path' => $media->path,
                'path' => null,
            ])->toArray() : [$this->new_media()];

        $this->projects = Project::query()->select('id', 'name')->get();
        $this->subProjects = SubProject::query()->select('id', 'name')->get();
    }

    public function submit()
    {
        $this->validate();

        try {
            DB::beginTransaction();
            $count = Requisition::withTrashed()->count();
            $rno = $count + 1;
            $this->reference_no = 'REQ0'.$rno;
            $this->requisition->requested_by = auth()->user()->id;
            $this->requisition->reference_no ??= $this->reference_no;
            $openPeriod = FinancialPeriod::where('status', 'open')->first();
            if ($openPeriod->start <= $this->date && $this->date <= $openPeriod->end) {
                $this->requisition->date = $this->date;
            } else {
                return redirect()->back()->with('message.danger', 'The date does not fall in an open financial period.');
            }
            $this->requisition->expected_delivery_date = $this->expected_delivery_date;
            $this->requisition->notes = $this->notes;
            $this->requisition->total = $this->total;
            $this->requisition->donor_id = $this->donor_id;
            $this->requisition->user_id = auth()->user()->id;
            $this->requisition->project_id = $this->project_id;
            $this->requisition->sub_project_id = $this->sub_project_id != -1 ? $this->sub_project_id : null;
            $this->requisition->save();
            $this->requisition->items()->delete();
            $this->requisition->items()->createMany($this->fields);

            $this->requisition->items->each(function (RequisitionItem $item) {
                Sellable::query()->updateOrCreate([
                    'name' => $item->item,
                ], [
                    'buying_price' => $item->market_rate,
                ]);
            });

            $added_media = [];
            foreach ($this->media as $field) {
                $old_path = $field['current_path'];

                /** @var RequisitionMedia $media */
                $media = $field['id']
                    ? RequisitionMedia::query()->findOrFail($field['id'])
                    : new RequisitionMedia;
                $media->requisition_id = $this->requisition->id;
                $media->name = $field['name'];
                $media->path = $field['path']?->store('/public/requisitions/files') ?? $old_path;
                $media->save();

                // If the existing image as been replaced, delete it
                if (! empty($old_path) && $media->path != $old_path) {
                    Storage::delete($old_path);
                }

                $added_media[] = $media->id;
            }

            // To also delete the media through model events
            RequisitionMedia::query()
                ->where('requisition_id', $this->requisition->id)
                ->whereNotIn('id', $added_media)
                ->get()
                ->each
                ->delete();

            User::permission(['requisitions.update', 'requisitions.view', 'requisitions.approve'])
                ->get()
                ->each(function (User $user) {
                    $user->notify(new RequisitionCreated($this->requisition));
                });

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }

        return redirect()->route('requisition.index')->with('message.success', 'Requisition has been saved successfully');
    }

    public function render()
    {
        return view('livewire.requisitions.edit-requisition');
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

        $donor = Donor::query()->where('id', $this->donor_id)->first();
        $this->projects = $donor?->projects;
        $project = Project::query()->where('id', $this->project_id)->first();
        $this->subProjects = $project?->subProjects;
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
