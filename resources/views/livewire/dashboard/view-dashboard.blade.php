<!-- resources/views/livewire/ceo-dashboard.blade.php -->

<x-layouts.page>
    <x-slot:sidenav>
        <x-nav.side.wrapper>
            <x-oteelabs.nav.side />
        </x-nav.side.wrapper>
    </x-slot>

    <div class="abn-dashboard">
        <section class="abn-welcome" aria-label="Dashboard overview">
            <div>
                <p class="abn-welcome-kicker">{{ now()->format('l, d F Y') }}</p>
                <h1>Welcome back, {{ auth()->user()?->name ?? 'User' }}</h1>
                <p>Here is a summary of your organisation's latest financial activity.</p>
            </div>
            <a href="{{ route('requisition.edit') }}" class="abn-primary-action">
                <i class="fa-solid fa-plus"></i>
                <span>New requisition</span>
            </a>
        </section>

        <section class="abn-metrics" aria-label="Key metrics">
            <a href="{{ route('requisition.index') }}" class="abn-metric-card abn-metric-purple">
                <span class="abn-metric-icon"><i class="fa-solid fa-file-circle-check"></i></span>
                <span class="abn-metric-copy">
                    <strong>{{ number_format($metrics['requisitions']) }}</strong>
                    <span>Requisitions</span>
                </span>
                <i class="fa-solid fa-arrow-right abn-metric-arrow"></i>
            </a>

            <a href="{{ route('payments.index') }}" class="abn-metric-card abn-metric-green">
                <span class="abn-metric-icon"><i class="fa-solid fa-money-bill-transfer"></i></span>
                <span class="abn-metric-copy">
                    <strong>{{ number_format($metrics['payments']) }}</strong>
                    <span>Payments</span>
                </span>
                <i class="fa-solid fa-arrow-right abn-metric-arrow"></i>
            </a>

            <a href="{{ route('purchase-orders.index') }}" class="abn-metric-card abn-metric-blue">
                <span class="abn-metric-icon"><i class="fa-solid fa-cart-shopping"></i></span>
                <span class="abn-metric-copy">
                    <strong>{{ number_format($metrics['purchaseOrders']) }}</strong>
                    <span>Purchase orders</span>
                </span>
                <i class="fa-solid fa-arrow-right abn-metric-arrow"></i>
            </a>

            <a href="{{ route('invoices.index') }}" class="abn-metric-card abn-metric-orange">
                <span class="abn-metric-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                <span class="abn-metric-copy">
                    <strong>{{ number_format($metrics['invoices']) }}</strong>
                    <span>Invoices</span>
                </span>
                <i class="fa-solid fa-arrow-right abn-metric-arrow"></i>
            </a>
        </section>

        <section class="abn-dashboard-grid">
            <article class="abn-panel abn-recent-panel">
                <header class="abn-panel-header">
                    <div>
                        <p class="abn-panel-eyebrow">Activity</p>
                        <h2>Recent requisitions</h2>
                    </div>
                    <a href="{{ route('requisition.index') }}">View all <i class="fa-solid fa-arrow-right"></i></a>
                </header>

                <div class="abn-table-wrap">
                    <table class="abn-table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Date</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentRequisitions as $requisition)
                                <tr>
                                    <td>
                                        <a href="{{ route('requisition.view', $requisition->id) }}">
                                            {{ $requisition->reference_no ?: 'REQ-' . $requisition->id }}
                                        </a>
                                    </td>
                                    <td>{{ optional($requisition->date)->format('d M Y') ?: $requisition->created_at->format('d M Y') }}</td>
                                    <td class="text-end">{{ number_format((float) $requisition->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="abn-empty">No requisitions created yet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </article>

            <aside class="abn-panel abn-actions-panel">
                <header class="abn-panel-header">
                    <div>
                        <p class="abn-panel-eyebrow">Shortcuts</p>
                        <h2>Quick actions</h2>
                    </div>
                </header>
                <div class="abn-actions">
                    <a href="{{ route('requisition.edit') }}">
                        <span class="abn-action-icon abn-action-purple"><i class="fa-solid fa-file-circle-plus"></i></span>
                        <span><strong>Create requisition</strong><small>Submit a new request</small></span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('purchase-order.edit') }}">
                        <span class="abn-action-icon abn-action-blue"><i class="fa-solid fa-cart-plus"></i></span>
                        <span><strong>Create purchase order</strong><small>Prepare a supplier order</small></span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('invoice.edit') }}">
                        <span class="abn-action-icon abn-action-orange"><i class="fa-solid fa-file-invoice"></i></span>
                        <span><strong>Create invoice</strong><small>Issue a new invoice</small></span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                    <a href="{{ route('payment.create') }}">
                        <span class="abn-action-icon abn-action-green"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                        <span><strong>Record payment</strong><small>Add an incoming or outgoing payment</small></span>
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </aside>
        </section>
    </div>
</x-layouts.page>
