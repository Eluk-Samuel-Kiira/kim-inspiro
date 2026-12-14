<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('order')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_title' => 'nullable|string|max:255',
            'quote' => 'required|string',
        ]);

        try {
            Testimonial::create([
                'client_name' => $request->client_name,
                'client_title' => $request->client_title,
                'quote' => $request->quote,
                'is_approved' => true, // Manually added ones are auto-approved
                'order' => Testimonial::max('order') + 1,
            ]);

            return response()->json(['success' => true, 'message' => 'Testimonial added successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'client_title' => 'nullable|string|max:255',
            'quote' => 'required|string',
        ]);

        try {
            $testimonial->update([
                'client_name' => $request->client_name,
                'client_title' => $request->client_title,
                'quote' => $request->quote,
            ]);

            return response()->json(['success' => true, 'message' => 'Testimonial updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Testimonial $testimonial)
    {
        try {
            $testimonial->delete();
            return response()->json(['success' => true, 'message' => 'Testimonial deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete testimonial'], 500);
        }
    }

    public function toggleApproval(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => !$testimonial->is_approved]);
        return response()->json(['success' => true, 'message' => 'Approval status updated', 'is_approved' => $testimonial->is_approved]);
    }
}