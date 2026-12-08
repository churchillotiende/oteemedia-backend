<?php

namespace App\Livewire\Proposals;

use App\Models\Proposals\Proposal;
use App\Models\Proposals\ProposalTemplate;
use App\Models\Shared\ThematicArea;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ShowProposalTemplate extends Component
{
    use WithPagination;

    public ?ProposalTemplate $template;

    public ?int $proposalCount;

    public ?int $avgBudget;

    public ?int $topBudget;

    public ?int $lowestBudget;

    public ?Collection $thematicAreas;

    #[Url]
    public ?string $search;

    #[Url]
    public ?string $thematic_area_id = '';

    #[Url]
    public ?string $order_by_budget = '';

    public function mount(ProposalTemplate $template)
    {
        $this->template = $template;

        /** @var \Illuminate\Database\Eloquent\Builder $proposal_query */
        $proposal_query = Proposal::query()
            ->where('proposal_template_id', $template->id);

        $this->proposalCount = (clone $proposal_query)->count();
        $this->avgBudget = (int) (clone $proposal_query)
            ->select(\DB::raw('avg(budget) as budget_avg'))
            ->whereNotNull('budget')
            ->first()['budget_avg'];
        $this->topBudget = (int) (clone $proposal_query)
            ->select(\DB::raw('max(budget) as budget_max'))
            ->whereNotNull('budget')
            ->first()['budget_max'];
        $this->lowestBudget = (int) (clone $proposal_query)
            ->select(\DB::raw('min(budget) as budget_min'))
            ->whereNotNull('budget')
            ->first()['budget_min'];

        $this->thematicAreas = ThematicArea::query()
            ->whereHas('proposal', function (Builder $q) use ($template) {
                $q->where('proposal_template_id', $template->id);
            })
            ->orderBy('title')
            ->get()
            ->map(fn (ThematicArea $thematicArea) => [
                'id' => $thematicArea->id,
                'title' => $thematicArea->title,
            ]);
    }

    public function render()
    {
        $this->order_by_budget = match ($this->order_by_budget) {
            'ASC' => 'ASC',
            'DESC' => 'DESC',
            default => ''
        };

        $records = Proposal::query()
            ->with(['thematicArea:id,title', 'template:id,name'])
            ->where('proposal_template_id', $this->template->id)
            ->when(! $this->order_by_budget, function (Builder $q) {
                $q->orderByDesc('id');
            })
            ->when($this->order_by_budget, function (Builder $q) {
                $q->orderBy('budget', $this->order_by_budget);
            })
            ->when(
                ! empty($this->search),
                fn (Builder $q) => $q->where('title', 'like', "%{$this->search}%")
            )
            ->when(
                ! empty($this->thematic_area_id),
                fn (Builder $q) => $q->where('thematic_area_id', $this->thematic_area_id)
            )
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Proposal $proposal) => (object) [
                'id' => $proposal->id,
                'title' => $proposal->title,
                'thematicArea' => $proposal->thematicArea->title,
                'partner' => $proposal->partner->name,
                'budget' => $proposal->budget,
                'variance' => $variance = floatval($proposal->budget) - floatval($this->template->budget ?? 0),
                'overBudget' => $variance > 0 ? 1 : 0,
                'created_at' => $proposal->created_at->toDateTimeString(),
                'deactivated_at' => $proposal->deactivated_at,
            ]);

        return view('livewire.proposals.show-proposal-template', compact('records'));
    }

    public function toggleOrderingByBudget(): void
    {
        if (! $this->order_by_budget) {
            $this->order_by_budget = 'DESC';

            return;
        }

        if ($this->order_by_budget == 'DESC') {
            $this->order_by_budget = 'ASC';

            return;
        }

        if ($this->order_by_budget == 'ASC') {
            $this->order_by_budget = '';

            return;
        }
    }
}
