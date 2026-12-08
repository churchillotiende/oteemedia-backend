<?php

namespace App\Livewire\Shared;

use App\Models\Shared\ModelBudget;
use App\Models\Shared\ModelBudgetItem;
use App\Models\Tax;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

class EditModelBudget extends Component
{
    public ?ModelBudget $budget;

    public ?string $gross_total;

    public ?string $tax_total;

    public ?string $net_total;

    public ?string $notes;

    public ?array $items;

    public ?Collection $cached_taxes;

    #[Url]
    public ?string $prev_url;

    #[Computed]
    public function taxes(): Collection
    {
        return Tax::query()
            ->orderBy('tax')
            ->get();
    }

    public function rules(): array
    {
        return [
            'notes' => 'nullable|string',
            'items.*' => 'required|array',
            'items.*.name' => 'required|string',
            'items.*.tax_id' => 'nullable|integer|exists:taxes,id',
            'items.*.tax_method' => 'nullable|string',
            'items.*.tax_percentage' => 'nullable|numeric|min:0',
            'items.*.before_tax' => 'nullable|numeric|min:0',
            'items.*.tax_amount' => 'nullable|numeric|min:0',
            'items.*.after_tax' => 'nullable|numeric|min:0',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'items.*.name.required' => 'This field is required',
            'items.*.quantity.required' => 'This field is required',
            'items.*.quantity.min' => 'The minimum amount should be 0',
            'items.*.unit_price.required' => 'This field is required',
            'items.*.unit_price.min' => 'The minimum amount should be 0',
        ];
    }

    public function mount(ModelBudget $budget)
    {
        $this->budget = $budget;
        $this->notes = $budget->notes ?? '';
        $this->budget->load('items', 'referenceable');

        $this->cached_taxes = Tax::all();

        $this->gross_total = number_format($budget->gross_total ?? 0, 2);
        $this->tax_total = number_format($budget->tax_total ?? 0, 2);
        $this->net_total = number_format($budget->net_total ?? 0, 2);

        $this->items = count($this->budget->items) > 0
            ? $this->budget->items->map(fn (ModelBudgetItem $item) => [
                'id' => $item->id,
                'uuid' => strval(\Str::uuid()),
                'name' => $item->name,
                'tax_id' => $item->tax_id,
                'tax_percentage' => $item->tax_percentage,
                'tax_method' => $item->tax_method,
                'before_tax' => $item->before_tax,
                'tax_amount' => $item->tax_amount,
                'after_tax' => $item->after_tax,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'total' => $item->total,
                'total_str' => number_format($item->total, 2),
            ])->toArray()
            : [[
                'id' => null,
                'uuid' => strval(\Str::uuid()),
                'tax_id' => '',
                'tax_percentage' => '',
                'tax_method' => '',
                'before_tax' => '',
                'tax_amount' => '',
                'after_tax' => '',
                'quantity' => '',
                'unit_price' => '',
                'total' => '',
                'total_str' => '',
            ]];
    }

    public function render()
    {
        return view('livewire.shared.edit-model-budget');
    }

    public function addItem()
    {
        $this->items[] = [
            'id' => null,
            'uuid' => strval(\Str::uuid()),
            'tax_id' => '',
            'tax_percentage' => '',
            'tax_method' => '',
            'before_tax' => '',
            'tax_amount' => '',
            'after_tax' => '',
            'quantity' => '',
            'unit_price' => '',
            'total' => '',
            'total_str' => '',
        ];
    }

    public function removeItem(int $id): void
    {
        array_splice($this->items, $id, 1);
        $this->calculate_totals();
    }

    public function submit()
    {
        $this->validate();

        $numeric_or_null = fn ($val) => is_numeric($val) ? (int) $val : null;

        try {
            \DB::beginTransaction();

            $added_items = [];
            $gross_total = 0;
            $tax_total = 0;
            $net_total = 0;
            foreach ($this->items as $item) {
                $modelBudgetItem = $item['id']
                    ? ModelBudgetItem::query()->findOrFail($item['id'])
                    : new ModelBudgetItem;

                $modelBudgetItem->model_budget_id = $this->budget->id;
                $modelBudgetItem->name = $item['name'];
                $modelBudgetItem->quantity = $item['quantity'];
                $modelBudgetItem->unit_price = $item['unit_price'];
                $modelBudgetItem->tax_id = $numeric_or_null($item['tax_id']);
                $modelBudgetItem->tax_method = $item['tax_method'];
                $modelBudgetItem->tax_percentage = $numeric_or_null($item['tax_percentage']);
                $modelBudgetItem->before_tax = $numeric_or_null($item['before_tax']);
                $modelBudgetItem->tax_amount = $numeric_or_null($item['tax_amount']);
                $modelBudgetItem->after_tax = $numeric_or_null($item['after_tax']);
                $modelBudgetItem->total = $item['total'];
                $modelBudgetItem->save();

                $gross_total += $item['before_tax'];
                $tax_total += $item['tax_amount'];
                $net_total += $item['total'];
                $added_items[] = $modelBudgetItem->id;
            }

            $this->budget->notes = $this->notes ?? '';
            $this->budget->gross_total = $gross_total;
            $this->budget->tax_total = $tax_total;
            $this->budget->net_total = $net_total;
            $this->budget->save();

            $this->budget->referenceable->budget = $net_total;
            $this->budget->referenceable->save();

            ModelBudgetItem::query()
                ->where('model_budget_id', $this->budget->id)
                ->whereNotIn('id', $added_items)
                ->delete();

            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();

            throw $e;
        }

        return redirect(urldecode($this->prev_url))->with('message.success', 'Record saved successfully');
    }

    public function updated($property)
    {
        if (
            preg_match("/^items\.\d+\.quantity$/", $property)
            || preg_match("/^items\.\d+\.unit_price$/", $property)
            || preg_match("/^items\.\d+\.tax_id$/", $property)
            || preg_match("/^items\.\d+\.tax_method$/", $property)
        ) {
            $keys = explode('.', $property);
            $idx = (int) $keys[1];

            $unit_price = $this->items[$idx]['unit_price'];
            $quantity = $this->items[$idx]['quantity'];
            $tax_id = $this->items[$idx]['tax_id'];
            $tax_method = $this->items[$idx]['tax_method'];

            $unit_price = is_numeric($unit_price) ? (float) $unit_price : 0;
            $quantity = is_numeric($quantity) ? (float) $quantity : 0;
            $total = $unit_price * $quantity;

            $tax_percentage = 0;
            if ($tax_id) {
                $tax_percentage = (float) $this->cached_taxes->where('id', $tax_id)->first()['tax'];
            }
            $tax_percentage = ! empty($tax_method) ? $tax_percentage : 0;
            $tax_amount = $tax_method == 'inclusive'
                ? $total * $tax_percentage / (100 + $tax_percentage)
                : $total * $tax_percentage / 100;
            $before_tax = $tax_method == 'inclusive'
                ? $total - $tax_amount
                : $total;
            $after_tax = $tax_method == 'inclusive'
                ? $total
                : $total + $tax_amount;
            $total = $after_tax;

            $this->items[$idx]['tax_percentage'] = $tax_percentage;
            $this->items[$idx]['before_tax'] = round($before_tax, 2);
            $this->items[$idx]['after_tax'] = round($after_tax, 2);
            $this->items[$idx]['tax_amount'] = round($tax_amount, 2);
            $this->items[$idx]['total'] = round($total, 2);
            $this->items[$idx]['total_str'] = number_format($total, 2);
            $this->calculate_totals();
        }
    }

    public function calculate_totals()
    {
        $gross_total = 0;
        $tax_total = 0;
        $net_total = 0;
        foreach ($this->items as $item) {
            $gross_total += is_numeric($item['before_tax']) ? $item['before_tax'] : 0;
            $tax_total += is_numeric($item['tax_amount']) ? $item['tax_amount'] : 0;
            $net_total += is_numeric($item['after_tax']) ? $item['after_tax'] : 0;
        }

        $this->gross_total = number_format($gross_total, 2);
        $this->tax_total = number_format($tax_total, 2);
        $this->net_total = number_format($net_total, 2);
    }
}
