<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:services',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_negotiable' => 'boolean',
            'delivery_days' => 'nullable|integer|min:1',
            'revisions' => 'nullable|integer|min:0',
            'badge_color' => 'required|string|in:blue,indigo,purple,pink,red,orange,yellow,green,teal,cyan,gray',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'required|integer|min:0',
            'features' => 'nullable|string', // Will be exploded by new lines
        ]);

        if (!empty($validated['features'])) {
            $validated['features'] = array_filter(array_map('trim', explode("\n", $validated['features'])));
        }
        else {
            $validated['features'] = [];
        }

        Service::create($validated);
        return redirect()->route('admin.services.index')->with('success', 'Paket Jasa ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('services')->ignore($service->id)],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_negotiable' => 'boolean',
            'delivery_days' => 'nullable|integer|min:1',
            'revisions' => 'nullable|integer|min:0',
            'badge_color' => 'required|string|in:blue,indigo,purple,pink,red,orange,yellow,green,teal,cyan,gray',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'required|integer|min:0',
            'features' => 'nullable|string',
        ]);

        if (!empty($validated['features'])) {
            $validated['features'] = array_filter(array_map('trim', explode("\n", $validated['features'])));
        }
        else {
            $validated['features'] = [];
        }

        $service->update($validated);
        return redirect()->route('admin.services.index')->with('success', 'Paket Jasa diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->requests()->count() > 0) {
            return back()->with('error', 'Tidak dapat dihapus karena jasa ini sudah memiliki request dari pelanggan.');
        }

        $service->delete();
        return back()->with('success', 'Paket Jasa dihapus.');
    }
}
