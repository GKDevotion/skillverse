<?php
namespace Modules\FocusZonePaymentReconciliation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FocusZonePurchaseOrderPayments\Models\PurchaseOrderPayment;
use Modules\FocusZonePaymentReconciliation\Models\PaymentReconciliation;

class PaymentReconciliationController extends Controller
{
    public function index()
    {
        $payments = PurchaseOrderPayment::where('user_id', auth()->id())->latest('paid_on')->paginate(25);
        $records = PaymentReconciliation::where('user_id', auth()->id())->get()->keyBy('payment_id');
        return view('focuszonepaymentreconciliation::index', compact('payments','records'));
    }

    public function store(Request $request, PurchaseOrderPayment $payment)
    {
        abort_unless((int)$payment->user_id === (int)auth()->id(), 404);
        $data = $request->validate([
            'reconciliation_status'=>['required','in:pending,matched,needs_review,not_in_statement'],
            'statement_reference'=>['nullable','string','max:120'],
            'statement_date'=>['nullable','date'],
            'note'=>['nullable','string','max:2000'],
        ]);
        $data['user_id'] = auth()->id();
        $data['reviewed_at'] = $data['reconciliation_status'] === 'pending' ? null : now();
        PaymentReconciliation::updateOrCreate(
            ['user_id'=>auth()->id(),'payment_id'=>$payment->id],
            $data
        );
        return back()->with('success','Reconciliation status saved. This is a manual record, not a bank confirmation.');
    }
}
