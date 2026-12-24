<?php

namespace Modules\Support\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Support\Models\SupportRequest;

class AdminSupportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'open');
        abort_unless(in_array($status, ['open', 'in_progress', 'resolved', 'closed', 'all'], true), 422);
        $query = SupportRequest::with('user:id,name')->latest();
        if ($status !== 'all') $query->where('status', $status);
        $requests = $query->paginate(20)->withQueryString();

        return view('support::admin.index', compact('requests', 'status'));
    }

    public function update(Request $request, SupportRequest $supportRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['open', 'in_progress', 'resolved', 'closed'])],
            'priority' => ['required', Rule::in(['low', 'normal', 'high', 'urgent'])],
            'admin_reply' => ['nullable', 'string', 'max:10000'],
        ]);

        $supportRequest->update([
            ...$data,
            'assigned_to' => $request->user()->id,
            'resolved_at' => in_array($data['status'], ['resolved', 'closed'], true) ? now() : null,
        ]);

        return back()->with('success', 'Support request updated.');
    }
}
