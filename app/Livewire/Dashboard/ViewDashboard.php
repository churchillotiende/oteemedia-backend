<?php

namespace App\Livewire\Dashboard;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PurchaseOrder;
use App\Models\Requisition;
use Livewire\Component;

class ViewDashboard extends Component
{
    public function render()
    {
        $metrics = [
            'requisitions' => Requisition::count(),
            'payments' => Payment::count(),
            'purchaseOrders' => PurchaseOrder::count(),
            'invoices' => Invoice::count(),
        ];

        $recentRequisitions = Requisition::query()
            ->latest()
            ->take(5)
            ->get();

        $recentInvoices = Invoice::query()
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard.view-dashboard', compact(
            'metrics',
            'recentRequisitions',
            'recentInvoices'
        ));
    }
}
