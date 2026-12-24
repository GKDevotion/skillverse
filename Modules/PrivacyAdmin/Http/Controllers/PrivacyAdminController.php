<?php

namespace Modules\PrivacyAdmin\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\PrivacyRequests\Models\PrivacyRequest;

class PrivacyAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = PrivacyRequest::query()->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $requests = $query->paginate(25)->withQueryString();

        return view('privacyadmin::requests.index', compact('requests'));
    }

    public function update(Request $request, PrivacyRequest $privacyRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['submitted', 'in_review', 'completed', 'rejected'])],
            'admin_response' => ['nullable', 'string', 'max:5000'],
        ]);

        $privacyRequest->status = $data['status'];
        $privacyRequest->admin_response = $data['admin_response'] ?? null;
        $privacyRequest->reviewed_at = in_array($data['status'], ['completed', 'rejected'], true) ? now() : null;
        $privacyRequest->save();

        return redirect()->route('admin.privacy-requests.index')
            ->with('success', 'Privacy request status updated.');
    }
}
