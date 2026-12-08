<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <x-layouts.page-header title="Reports">
        <x-slot:breadcrumbs>
            <x-nav.crumbs.link title="Home" href="/" />
            <x-nav.crumbs.active title="Profit And Loss" />
        </x-slot>

        <x-slot:actions>
            <x-action.button class="btn-sm" text="Excel" icon="fa-solid fa-print" wire:click="printProfitAndLossExcel" />
            <x-action.button class="btn-sm" text="PDF" icon="fa-solid fa-print" wire:click="printProfitAndLossPDF" />
            <x-action.button class="btn-sm" text="Send" icon="fa-solid fa-envelope" outline='1' data-bs-toggle="modal" data-bs-target="#sendEmailModal" />

        </x-slot>
    </x-layouts.page-header>

    <main class="row">
        <x-card.base>
            <div class="row">
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.input type="date" label="From:" wire:model.live.debounce.750ms="start_date" />
                </div>
                <div class="pb-2 col-md-4 col-xl-3">
                    <x-form.input type="date" label="To:" wire:model.live.debounce.750ms="end_date" />
                </div>
            </div>
        </x-card.base>
        <div class="py-2"></div>
        <x-card.base>
            <div class="pb-2 col-md-4 col-xl-3">
                <h4>P&L between : {{ $start_date }} and {{ $end_date }}</h4>
            </div>
        </x-card.base>
        <x-card.base>
            <div class="content-body">
                <div class="row">
                    <div class="col-12">
                        @php
                            $balance_cluster = [];
                        @endphp
                        @foreach (['Income', 'COG', 'Expense', 'Summary'] as $i => $type)
                            <div class="card">
                                <div class="card-content print_me">
                                    @if ($i < 3)
                                        <h5 class="title {{ $bg_styles[$i] }} p-1 white">
                                            @php
                                                if ($type == 'Income') {
                                                    echo 'Revenue';
                                                } elseif ($type == 'COG') {
                                                    echo $type;
                                                } else {
                                                    echo 'Indirect ' . $type;
                                                }
                                            @endphp
                                        </h5>
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Account No</th>
                                                    <th>Account</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $gross_balance = 0;
                                                    $j = 0;
                                                @endphp
                                                @foreach ($accounts as $account)
                                                    @php
                                                        $is_revenue = $i == 0 && $account->account_type == $type;
                                                        $is_cog = $i == 1 && $account->system == 'cog';
                                                        $is_dir_expense = $i == 2 && $account->account_type == $type && $account->system != 'cog';
                                                    @endphp
                                                    @if ($is_revenue || $is_cog || $is_dir_expense)
                                                        @php
                                                            $balance = 0;

                                                            $debit = $account
                                                                ->transactions()
                                                                ->when(@$dates, fn($q) => $q->whereBetween('tr_date', $dates))
                                                                ->sum('debit');

                                                            $credit = $account
                                                                ->transactions()
                                                                ->when(@$dates, fn($q) => $q->whereBetween('tr_date', $dates))
                                                                ->sum('credit');

                                                            if ($type == 'Income') {
                                                                $credit_balance = round($credit - $debit, 2);
                                                                $balance = $credit_balance;
                                                            } else {
                                                                $debit_balance = round($debit - $credit, 2);
                                                                $balance = $debit_balance;
                                                            }

                                                            $gross_balance += $balance;
                                                            $j++;
                                                        @endphp
                                                        @if ($balance)
                                                            <tr>
                                                                <td>{{ $j }}</td>
                                                                <td>{{ $account->number }}</td>
                                                                <td>{{ $account->name }}</td>
                                                                <td>{{ numberFormat($balance) }}</td>
                                                            </tr>
                                                        @endif
                                                    @endif
                                                @endforeach
                                                <tr>
                                                    @for ($k = 0; $k < 3; $k++)
                                                        <td></td>
                                                    @endfor
                                                    <td>
                                                        <h3 class="text-xl-left">{{ numberFormat($gross_balance) }}</h3>
                                                    </td>
                                                </tr>
                                                @php
                                                    $balance_cluster[] = compact('type', 'gross_balance');
                                                @endphp
                                            </tbody>
                                        </table>
                                    @else
                                        <h5 class="title {{ $bg_styles[$i] }} p-1 white">{{ $type }}</h5>
                                        <table class="table table-striped table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Accounts</th>
                                                    <th>Balance</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $gross_profit = $balance_cluster[0]['gross_balance'] - $balance_cluster[1]['gross_balance'];
                                                    $net_profit = $gross_profit - $balance_cluster[2]['gross_balance'];
                                                @endphp
                                                <tr>
                                                    <td>Revenue</td>
                                                    <td>
                                                        <h5>{{ numberFormat($balance_cluster[0]['gross_balance']) }}
                                                        </h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>{{ $balance_cluster[1]['type'] }}</td>
                                                    <td>
                                                        <h5>- {{ numberFormat($balance_cluster[1]['gross_balance']) }}
                                                        </h5>
                                                    </td>
                                                </tr>
                                                <tr style="border-top: 2px solid grey;">
                                                    <td><i>Gross Profit</i></td>
                                                    <td>
                                                        <h5><b>{{ numberFormat($gross_profit) }}</b></h5>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Indirect Expense</td>
                                                    <td>
                                                        <h5>- {{ numberFormat($balance_cluster[2]['gross_balance']) }}
                                                        </h5>
                                                    </td>
                                                </tr>
                                                <tr style="border-top: 2px solid grey;">
                                                    <td><i>Net Profit</i></td>
                                                    <td>
                                                        <h5><b>{{ numberFormat($net_profit) }}</b></h5>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </x-card.base>
    </main>

    <x-layouts.modal id="sendEmailModal" title="Send Profit and Loss Statement via Mail" size="lg">
        <form class="row g-2" wire:submit.prevent="sendProfitAndLoss">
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
