<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamMemberController extends Controller
{
    public function index()
    {
        $team = TeamMember::orderBy('order')->get();
        return view('admin.team.index', compact('team'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('team', 'public');
            }

            TeamMember::create([
                'name' => $request->name,
                'role' => $request->role,
                'image_path' => $imagePath,
                'order' => TeamMember::max('order') + 1,
                'is_active' => true,
            ]);

            return response()->json(['success' => true, 'message' => 'Team member added successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, TeamMember $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        try {
            $imagePath = $team->image_path;

            if ($request->boolean('remove_image')) {
                if ($team->image_path && Storage::disk('public')->exists($team->image_path)) {
                    Storage::disk('public')->delete($team->image_path);
                }
                $imagePath = null;
            }

            if ($request->hasFile('image')) {
                if ($team->image_path && Storage::disk('public')->exists($team->image_path)) {
                    Storage::disk('public')->delete($team->image_path);
                }
                $imagePath = $request->file('image')->store('team', 'public');
            }

            $team->update([
                'name' => $request->name,
                'role' => $request->role,
                'image_path' => $imagePath,
            ]);

            return response()->json(['success' => true, 'message' => 'Team member updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(TeamMember $team)
    {
        try {
            if ($team->image_path && Storage::disk('public')->exists($team->image_path)) {
                Storage::disk('public')->delete($team->image_path);
            }
            $team->delete();
            return response()->json(['success' => true, 'message' => 'Team member deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete member'], 500);
        }
    }

    public function toggleStatus(TeamMember $team)
    {
        $team->update(['is_active' => !$team->is_active]);
        return response()->json(['success' => true, 'message' => 'Status updated', 'is_active' => $team->is_active]);
    }
}