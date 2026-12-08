<x-layouts.page>

    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Accounts">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Accounts" />
        </x-slot>
        <x-slot:actions>
            @can('accounts.create')
                <x-action.create-link href="{{ route('account.edit') }}" />
            @endcan
        </x-slot>

    </x-layouts.page-header>
    <x-card.base>
        <div class="row g-1">
            <div class="pb-2 col-md-4 col-xl-3" style="margin-top:25px">
                <x-form.input wire:model.live.debounce.750ms="search" placeholder="Search" />
            </div>

            <!-- Second Column: Select Dropdown -->
            <div class="pb-2 col-md-4 col-xl-3">
                <x-form.select wire:model.live="currency_conversion_rate_id">
                    <option value="-1" disabled>Select Rate</option>
                    @foreach ($rates as $rate)
                        <option value="{{ $rate->id }}">{{ $rate->conversion_rate }}</option>
                    @endforeach
                </x-form.select>
            </div>
        </div>

        <x-data.table>
            <x-slot:thead>
                <th>Account Code</th>
                <th>Account</th>
                <th>Account Type</th>
                <th>Balance(USD)</th>
                <th>Balance(KES)</th>
                <th class="text-end">Actions</th>
            </x-slot>
            <x-slot:tbody>
                @forelse ($accounts as $account)
                    <tr onclick="window.location='{{ route('account.show', $account->id) }}'" style="cursor: pointer;">
                        <td>{{ $account->code }}</td>
                        {{-- TODO::Add placeholder --}}
                        <td>{{ $account->name }}</td>
                        <td>{{ $account->account_type }}</td>
                        @php
                            $balance_in_dollars = null;

                            if ($currency_conversion_rate_id != -1) {
                                $rate = \App\Models\Shared\CurrencyConversionRate::findOrFail($currency_conversion_rate_id);
                                $conversion_rate = $rate->conversion_rate;
                                $balance_in_dollars = $account->opening_balance * $conversion_rate;
                                $accountModel = \App\Models\Account::findOrFail($account->id);
                                $accountModel->opening_balance_in_dollars = $balance_in_dollars;
                                $accountModel->save();
                            } elseif (!empty($account->currency_conversion_rate_id)) {
                                $rate = \App\Models\Shared\CurrencyConversionRate::findOrFail($account->currency_conversion_rate_id);
                                $conversion_rate = $rate->conversion_rate;
                                $balance_in_dollars = $account->opening_balance * $conversion_rate;
                                $accountModel = \App\Models\Account::findOrFail($account->id);
                                $accountModel->opening_balance_in_dollars = $balance_in_dollars;
                                $accountModel->save();
                            }
                        @endphp

                        @if ($balance_in_dollars)
                            <td>{{ $account->opening_balance_in_dollars }}</td>
                        @elseif(!$balance_in_dollars)
                            <td>0.0</td>
                        @endif
                        <td>{{ $account->opening_balance }}</td>
                        <td class="text-end">
                            <div class="dropdown dropdown-action">
                                <a href="#" class="action-icon dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    @can('accounts.update')
                                        <a class="dropdown-item" href="{{ route('account.edit', $account->id) }}"><i class="fa-solid fa-pencil m-r-5"></i> Edit</a>
                                    @endcan
                                    @can('clients.delete')
                                        <button class="dropdown-item" wire:click="confirmDelete({{ $account->id }})" data-bs-toggle="modal" data-bs-target="#deleteAccount"><i
                                                class="fa-regular fa-trash-can m-r-5"></i> Delete</button>
                                    @endcan
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            No accounts were found
                        </td>
                    </tr>
                @endforelse
            </x-slot:tbody>
        </x-data.table>

        <x-nav.pagination>
            {{ $accounts->links() }}
        </x-nav.pagination>

    </x-card.base>
    <x-layouts.modal id="deleteAccount" title="Are you sure you want to delete this account?">
        <div class="col-12 d-flex justify-content-end gap-2">
            <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
            <x-action.button text="Delete" icon="fa-regular fa-trash-can m-r-5" wire:click="delete" />
        </div>
    </x-layouts.modal>
</x-layouts.page>
