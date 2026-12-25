<?php

namespace Modules\FocusZonePurchaseOrderStatusHistory\Services;

use Illuminate\Support\Facades\DB;
use Modules\FocusZonePurchaseOrderStatusHistory\Models\PurchaseOrderStatusHistory;

class PurchaseOrderStatusHistoryService
{
    public function record(int $userId, int $orderId, ?string $oldStatus, string $newStatus, ?string $reason = null): PurchaseOrderStatusHistory
    {
        return PurchaseOrderStatusHistory::create([
            'user_id' => $userId,
            'purchase_order_id' => $orderId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'reason' => $reason,
            'changed_at' => now(),
        ]);
    }

    public function historyFor(int $userId, int $orderId)
    {
        return PurchaseOrderStatusHistory::where('user_id', $userId)
            ->where('purchase_order_id', $orderId)
            ->latest('changed_at')
            ->get();
    }
}
