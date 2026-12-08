<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="{{ $reconciliation?->id ?? 'Bank Reconciliation' }}">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.link title="Bank Reconciliation" href="{{ route('reconciliations.index') }}" />

            <x-nav.crumbs.active title="Edit" />
        </x-slot>
        <x-slot:actions>
            <x-action.back-link href="{{ route('reconciliations.index') }}" />
        </x-slot>
    </x-layouts.page-header>

    <x-card.base>
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-4">
                        <x-form.select label="Filter by bank" wire:model.live.debounce.750ms="bankAccountId" name="bankAccountId">
                            <x-slot:slot>
                                <option>-- Select Bank Account --</option>
                                @foreach ($this->bankAccounts as $bankAccount)
                                    <option value="{{ $bankAccount->id }}">{{ $bankAccount->account_name }}</option>
                                @endforeach
                            </x-slot>
                        </x-form.select>
                    </div>
                    <div class="col-md-2">
                        <x-form.input type="date" label="Start Date" value="" wire:model.live.debounce.750ms="start_date" name="start_date" />
                    </div>
                    <div class="col-md-2">
                        <x-form.input type="date" label="End Date" value="" wire:model.live.debounce.750ms="end_date" name="end_date" />
                    </div>
                </div>
            </div>
        </div>
        <br>
        <br>
        <form wire:submit.prevent="submit">
            <x-data.table>
                <x-slot:thead>
                    <th></th>
                    <th>Transaction ID</th>
                    <th>Date</th>
                    <th>Note/Transacti on Ref</th>
                    <th>Debit</th>
                    <th>Credit</th>
                </x-slot>
                <x-slot:tbody>
                    @forelse ($this->transactions as $transaction)
                        <tr>
                            <td>
                                <input type="checkbox" wire:model="selectedTransactions" value="{{ $transaction->id }}">
                            </td>
                            <td>{{ $transaction->id }}</td>
                            <td>{{ $transaction->created_at->toDateString() }}</td>
                            <td>{{ $transaction->reference_number }}</td>
                            <td>{{ numberFormat($transaction->debit) }}</td>
                            <td>{{ numberFormat($transaction->credit) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9">
                                No transactions were found.
                            </td>
                        </tr>
                    @endforelse
                </x-slot:tbody>
            </x-data.table>
            <div class="row">
                <div style="padding-top: 10px;">
                    <x-action.button text="Reconcile" type="submit" />
                </div>
            </div>
        </form>
    </x-card.base>
</x-layouts.page>
