<?php
namespace Modules\FocusZonePurchaseOrderAging\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\FocusZonePurchaseOrders\Models\FocusZonePurchaseOrder;
use Modules\FocusZonePurchaseOrderPayments\Models\PurchaseOrderPayment;

class PurchaseOrderAgingController extends Controller
{
    public function index()
    {
        $orders = FocusZonePurchaseOrder::where('user_id',auth()->id())
            ->orderBy('expected_on')->get();
        $payments = PurchaseOrderPayment::where('user_id',auth()->id())
            ->select('purchase_order_id','currency',DB::raw('SUM(amount) as paid_total'))
            ->groupBy('purchase_order_id','currency')->get()
            ->keyBy(fn($row)=>$row->purchase_order_id.'|'.strtoupper($row->currency));

        $today = now()->startOfDay();
        $rows = $orders->map(function($order) use ($payments,$today) {
            $currency = strtoupper((string)($order->currency ?: 'INR'));
            $paid = (float)($payments->get($order->id.'|'.$currency)->paid_total ?? 0);
            $total = (float)($order->line_total ?? 0);
            $dueDate = $order->expected_on ? \Illuminate\Support\Carbon::parse($order->expected_on)->startOfDay() : null;
            $daysOverdue = $dueDate && $dueDate->lt($today) ? $dueDate->diffInDays($today) : 0;
            return [
                'order'=>$order,'currency'=>$currency,'total'=>$total,'paid'=>$paid,
                'balance'=>max(0,$total-$paid),'days_overdue'=>$daysOverdue,
                'bucket'=>!$dueDate ? 'No due date' : ($daysOverdue===0 ? 'Current / not overdue' : ($daysOverdue<=30 ? '1–30 days' : ($daysOverdue<=60 ? '31–60 days' : 'Over 60 days'))),
            ];
        });
        return view('focuszonepurchaseorderaging::index',compact('rows'));
    }
}
