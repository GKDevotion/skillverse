<?php
namespace Modules\FocusZoneSupplierInvoiceHistory\Services;
use Modules\FocusZoneSupplierInvoiceHistory\Models\SupplierInvoiceHistory;
class InvoiceHistoryService {
    public function record(int $userId,int $invoiceId,?string $oldStatus,string $newStatus,?string $note=null): SupplierInvoiceHistory {
        return SupplierInvoiceHistory::create(['user_id'=>$userId,'invoice_id'=>$invoiceId,'old_status'=>$oldStatus,'new_status'=>$newStatus,'note'=>$note,'changed_at'=>now()]);
    }
}
