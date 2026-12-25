<?php
namespace Modules\FocusZoneStatementMatchHistory\Services;
use Modules\FocusZoneStatementMatchHistory\Models\StatementMatchHistory;
class StatementMatchHistoryService {
 public function record(int $userId,int $lineId,?int $invoiceId,string $action,?string $oldStatus,?string $newStatus,?string $note=null): void {
  StatementMatchHistory::create([
   'user_id'=>$userId,'statement_line_id'=>$lineId,'invoice_id'=>$invoiceId,
   'action'=>$action,'old_status'=>$oldStatus,'new_status'=>$newStatus,'note'=>$note,
  ]);
 }
}
