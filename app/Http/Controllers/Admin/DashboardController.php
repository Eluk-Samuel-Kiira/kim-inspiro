<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard() : View 
    {
        // Initial load (Defaults to 7 days)
        $stats = $this->calculateStats('7days');
        
        $recent_bookings = Booking::orderBy('created_at', 'desc')->take(5)->get();
        $recent_posts = BlogPost::orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboards.dashboard', compact('stats', 'recent_bookings', 'recent_posts'));
    }

    // AJAX Endpoint for filtering
    public function getStats(Request $request)
    {
        $range = $request->get('range', '7days');
        return response()->json($this->calculateStats($range));
    }

    private function calculateStats($range)
    {
        $start = null;
        $end = Carbon::now();

        switch ($range) {
            case 'today': $start = Carbon::today(); break;
            case 'yesterday': $start = Carbon::yesterday()->startOfDay(); $end = Carbon::yesterday()->endOfDay(); break;
            case '28days': $start = Carbon::now()->subDays(28)->startOfDay(); break;
            case '3months': $start = Carbon::now()->subMonths(3)->startOfDay(); break;
            case '6months': $start = Carbon::now()->subMonths(6)->startOfDay(); break;
            case 'all': $start = null; break;
            case '7days': 
            default: $start = Carbon::now()->subDays(7)->startOfDay(); break;
        }

        return [
            'total_posts' => BlogPost::when($start, fn($q) => $q->whereBetween('created_at', [$start, $end]))->count(),
            'total_views' => BlogPost::when($start, fn($q) => $q->whereBetween('created_at', [$start, $end]))->sum('views'),
            'total_bookings' => Booking::when($start, fn($q) => $q->whereBetween('created_at', [$start, $end]))->count(),
            'pending_bookings' => Booking::when($start, fn($q) => $q->whereBetween('created_at', [$start, $end]))->where('status', 'pending')->count(),
            'total_team' => TeamMember::count(),
            'total_testimonials' => Testimonial::when($start, fn($q) => $q->whereBetween('created_at', [$start, $end]))->where('is_approved', true)->count(),
        ];
    }
}