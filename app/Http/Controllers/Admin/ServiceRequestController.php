<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRequest::with(['user', 'service']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        return view('admin.service_requests.index', compact('requests'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $request = $serviceRequest->load(['user', 'service']);
        return view('admin.service_requests.show', compact('request'));
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,reviewing,in_progress,completed,cancelled',
            'admin_notes' => 'nullable|string',
        ]);

        if (!$serviceRequest->responded_at && $validated['status'] !== 'pending') {
            $validated['responded_at'] = now();
        }

        $serviceRequest->update($validated);

        // TODO: Send Mail Notification to customer about status update

        return back()->with('success', 'Status permintaan jasa berhasil diperbarui.');
    }
}
