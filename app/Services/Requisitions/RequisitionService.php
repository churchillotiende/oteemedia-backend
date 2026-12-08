<?php

namespace App\Services\Requisitions;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Requisition;
use App\Models\RequisitionApproval;
use App\Models\Requisitions\TravelRequisition;
use App\Models\User;
use App\Notifications\RequisitionApprovedByProcurement;
use DB;
use Illuminate\Database\Eloquent\Model;
use Notification;

class RequisitionService
{
    /**
     * Approve a requisition.
     */
    public function approveRequisition(TravelRequisition|Requisition $requisition, int $userId): bool
    {
        $exists = RequisitionApproval::where([
            'requisition_id' => $requisition->id,
            'status_by' => $userId,
        ])->exists();

        if ($exists) {
            return false;
        }

        RequisitionApproval::create([
            'requisition_id' => $requisition->id,
            'status_by' => $userId,
            'stage' => 1,
            'status' => 'approved',
        ]);

        return true;
    }

    /**
     * Change the status of a requisition.
     */
    public function changeRequisitionStatus(TravelRequisition $requisition, array $data, User $user): void
    {
        DB::beginTransaction();
        try {
            $employee = auth()->user()?->employee;

            RequisitionApproval::create([
                'requisition_id' => $requisition->id,
                'user_id' => $user->id,
                'department' => $employee?->department,
                'status' => $data['status'],
                'notes' => $data['status_notes'],
            ]);

            $approvedColumn = $this->getApprovalColumn($requisition);
            $requisition->update([
                $approvedColumn => $data['status'] === 'approved',
            ]);

            $allowedUsers = User::permission(['requisitions.update', 'requisitions.view', 'requisitions.approve'])->get();
            Notification::send($allowedUsers, new RequisitionApprovedByProcurement($requisition, $data['status']));

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    /**
     * Convert a requisition to a purchase order.
     */
    public function convertToPurchaseOrder(TravelRequisition $requisition): PurchaseOrder
    {
        $count = PurchaseOrder::withTrashed()->count();
        $referenceNo = 'POD0'.($count + 1);

        $purchaseOrder = PurchaseOrder::firstOrCreate(
            [
                'referenceable_id' => $requisition->id,
                'referenceable_type' => get_class($requisition),
            ],
            [
                'reference_no' => $referenceNo,
                'order_date' => $requisition->departure_date ?? ($requisition->date ?? now()),
                'due_date' => $requisition->return_date ?? ($requisition->expected_delivery_date ?? now()->addDays(7)),
                'notes' => $requisition->note ?? ($requisition->notes ?? ''),
                'supplier_id' => $requisition->supplier_id,
                'subtotal' => $requisition->total,
                'total_amount' => $requisition->total,
                'user_id' => auth()->user()->id,
            ],
        );

        $items = $requisition->items;
        $items->each(function ($item) use ($purchaseOrder, $requisition) {
            $purchaseOrderItemData = [
                'purchase_order_id' => $purchaseOrder->id,
                'rate' => $item->cost ?? ($item->rate ?? 0),
                'amount' => $item->cost * ($item->quantity ?? 1),
            ];

            // Handle differences in item attributes
            if ($requisition instanceof TravelRequisition) {
                $purchaseOrderItemData['item'] = $item->travel_item ?? 'Travel Expense';
                $purchaseOrderItemData['quantity'] = $item->travel_quantity ?? 1;
            }
            //  else {
            //     $purchaseOrderItemData['item'] = $item->name ?? 'Requisition Item';
            //     $purchaseOrderItemData['quantity'] = $item->quantity ?? 1;
            // }

            PurchaseOrderItem::firstOrCreate($purchaseOrderItemData);
        });

        return $purchaseOrder;
    }

    /**
     * Get the approval column based on the requisition type.
     */
    protected function getApprovalColumn(Model $requisition): string
    {
        return $requisition instanceof TravelRequisition ? 'approved_by_procurement' : 'approved_by_procurement';
    }
}
