<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'features' => 'nullable|string', // We will convert comma-separated string to array
            'theme' => 'required|in:light,purple',
        ]);

        try {
            // Convert the comma-separated features string into a JSON array
            $featuresArray = null;
            if ($request->filled('features')) {
                $featuresArray = array_map('trim', explode(',', $request->features));
            }

            Service::create([
                'title' => $request->title,
                'description' => $request->description,
                'features' => $featuresArray,
                'theme' => $request->theme,
                'order' => Service::max('order') + 1, // Auto-increment order
                'is_active' => true,
            ]);

            return response()->json(['success' => true, 'message' => 'Service added successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'features' => 'nullable|string',
            'theme' => 'required|in:light,purple',
        ]);

        try {
            $featuresArray = null;
            if ($request->filled('features')) {
                $featuresArray = array_map('trim', explode(',', $request->features));
            }

            $service->update([
                'title' => $request->title,
                'description' => $request->description,
                'features' => $featuresArray,
                'theme' => $request->theme,
            ]);

            return response()->json(['success' => true, 'message' => 'Service updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Service $service)
    {
        try {
            $service->delete();
            return response()->json(['success' => true, 'message' => 'Service deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete service'], 500);
        }
    }

    public function toggleStatus(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);
        return response()->json(['success' => true, 'message' => 'Status updated', 'is_active' => $service->is_active]);
    }
}