<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Trial Balance" />
        </x-slot>
        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-print" wire:click="printTrialBalanceExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-print" wire:click="printTrialBalancePDF" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline="1" data-bs-toggle="modal" data-bs-target="#sendEmailModal" />
        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.input type="date" label="Start Date:" wire:model.live.debounce.750ms="start_date" />
                </div>
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.input type="date" label="End date:" wire:model.live.debounce.750ms="date" />
                </div>
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.select label="Donor" wire:model.live.debounce.750ms="donor_id" name="donor_id">
                        <option value="-1" disabled>--Select Donor--</option>
                        @foreach ($donors as $donor)
                            <option value="{{ $donor->id }}">{{ $donor?->name }}</option>
                        @endforeach
                    </x-form.select>
                </div>
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.select label="Project" wire:model.live.debounce.750ms="project_id" name="project_id">
                        <option value="-1" disabled>--Select Project--</option>
                        @if (!empty($projects))
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}">{{ $project?->name }}</option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.select label="Budget Line" wire:model.live.debounce.750ms="sub_project_id" name="sub_project_id">
                        <option value="-1" disabled>--Select Budget Line--</option>
                        @if (!empty($subProjects))
                            @foreach ($subProjects as $subProject)
                                <option value="{{ $subProject->id }}">{{ $subProject?->name }}</option>
                            @endforeach
                        @endif
                    </x-form.select>
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <div class="pb-2 col-md-12 col-xl-12">
                <h4>
                    <p>Balance as at: {{ \Carbon\Carbon::parse($start_date)->format('F Y') }} through: {{ \Carbon\Carbon::parse($date)->format('F Y') }}</p>
                </h4>
            </div>
        </x-card.base>
        <div class="py-2"></div>

        <x-card.base>
            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content print_me">
                                <div class="title bg-gradient-x-info p-1 white"></div>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Account No</th>
                                            <th>Particulars</th>
                                            <th>Debit</th>
                                            <th>Credit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $debit_total = 0;
                                            $credit_total = 0;
                                        @endphp
                                        @foreach ($accounts as $i => $account)
                                            @php
                                                // Calculate total debit and credit including direct account amounts and transactions up to the date
                                                $debitQuery = $account
                                                    ->transactions()
                                                    ->whereDate('transaction_date', '>=', $start_date)
                                                    ->whereDate('transaction_date', '<=', $date);

                                                $creditQuery = $account
                                                    ->transactions()
                                                    ->whereDate('transaction_date', '>=', $start_date)
                                                    ->whereDate('transaction_date', '<=', $date);

                                                // Apply the donor filter only if donor_id is provided
                                                if (!empty($donor_id) && $donor_id != -1) {
                                                    $debitQuery->where('donor_id', $donor_id);
                                                    $creditQuery->where('donor_id', $donor_id);
                                                }

                                                $debit = $debitQuery->sum('debit');
                                                $credit = $creditQuery->sum('credit');

                                                // Initialize debit and credit balances
                                                $debit_balance = 0;
                                                $credit_balance = 0;

                                                // Calculate balances based on account type
                                                if (in_array($account->account_type, ['Asset', 'Expense', 'Current Asset', 'Bank', 'Cash', 'Fixed Asset'], true)) {
                                                    $debit_balance = round($debit - $credit, 4);
                                                    if ($debit_balance < 0) {
                                                        $credit_balance = -$debit_balance;
                                                        $debit_balance = 0;
                                                    }
                                                } elseif (in_array($account->account_type, ['Income', 'Liability', 'Equity', 'Other Current Liability'], true)) {
                                                    $credit_balance = round($credit - $debit, 4);
                                                    if ($credit_balance < 0) {
                                                        $debit_balance = -$credit_balance;
                                                        $credit_balance = 0;
                                                    }
                                                }

                                                $debit_total += $debit_balance;
                                                $credit_total += $credit_balance;
                                            @endphp

                                            {{-- Only display rows with non-zero balances --}}
                                            @if ($debit_balance > 0 || $credit_balance > 0)
                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>ACC{{ $account->id }}</td>
                                                    <td>{{ $account->name }}</td>
                                                    <td>{{ $debit_balance > 0 ? numberFormat($debit_balance) : '' }}
                                                    </td>
                                                    <td>{{ $credit_balance > 0 ? numberFormat($credit_balance) : '' }}
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                        <tr>
                                            @for ($i = 0; $i < 3; $i++)
                                                <td></td>
                                            @endfor
                                            @foreach ([$debit_total, $credit_total] as $i => $val)
                                                <td>
                                                    <span class="text-xl-left h3">{{ numberFormat($val) }}</span>&nbsp;
                                                    @if (!$i && round($debit_total - $credit_total))
                                                        <span class="text-danger h5">({{ $debit_total - $credit_total }})</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-card.base>
    </main>

    <x-layouts.modal id="sendEmailModal" title="Send Trial Balance via Mail" size="lg">
        <form class="row g-2" wire:submit.prevent="sendTrialBalance">
            @foreach ($emails as $key => $email)
                <div class="col-12" key="key">
                    <x-form.input label="Email*" type="email" placeholder="Email Address" wire:model="emails.{{ $key }}" name="emails.{{ $key }}" />
                </div>
            @endforeach
            <div class="col-12">
                <x-action.button outline="1" text="Add Email" icon="fa-solid fa-plus" wire:click="addEmail" />
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <x-action.button color="secondary" text="Cancel" data-bs-dismiss="modal" />
                <x-action.button text="Send" icon="fa-solid fa-paper-plane" type="submit" />
            </div>
        </form>
    </x-layouts.modal>
</x-layouts.page>
