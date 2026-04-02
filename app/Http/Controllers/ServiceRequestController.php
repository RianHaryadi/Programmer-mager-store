<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function myRequests()
    {
        $requests = ServiceRequest::where('user_id', auth()->id())
            ->with('service')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pages.services.my_requests', compact('requests'));
    }

    public function create(Request $request)
    {
        $selectedService = null;
        if ($request->filled('service_id')) {
            $selectedService = Service::find($request->service_id);
        }

        $services = Service::where('is_active', true)->get();

        return view('pages.services.request', compact('services', 'selectedService'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'nullable|exists:services,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'nullable|date|after:today',
            'budget' => 'nullable|numeric|min:0',
            'reference_file' => 'nullable|file|mimes:pdf,doc,docx,zip|max:5120', // 5MB max
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        if ($request->hasFile('reference_file')) {
            $validated['reference_file'] = $request->file('reference_file')->store('service_references', 'public');
        }

        ServiceRequest::create($validated);

        return redirect()->route('services.my-requests')->with('success', 'Permintaan jasa berhasil dikirim. Tim kami akan segera meninjau dan menghubungi Anda divalidasi.');
    }
}
