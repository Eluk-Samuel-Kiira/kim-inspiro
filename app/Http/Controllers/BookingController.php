<?php

namespace App\Http\Controllers;

use App\Mail\NewBookingNotification;
use App\Models\Booking;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Store a consultation request.
     *
     * Tip: throttle it in routes/web.php ->
     *   Route::post('/bookings', [BookingController::class, 'store'])
     *        ->name('bookings.store')->middleware('throttle:5,1');
     */
    public function store(Request $request): JsonResponse
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success, store nothing.
        if ($request->filled('website')) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your booking request has been received. We will contact you shortly.',
            ]);
        }

        $data = $request->validate([
            'full_name'             => 'required|string|max:255',
            'email'                 => 'required|email|max:255',
            'phone'                 => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'organization'          => 'nullable|string|max:255',
            'service_interested_in' => 'nullable|string|max:255',
            'preferred_date'        => 'nullable|date|after_or_equal:today',
            'message'               => 'nullable|string|max:2000',
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        try {
            $booking = Booking::create($data + ['status' => 'pending']);
        } catch (\Throwable $e) {
            Log::error('Booking could not be saved', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }

        // The request is already saved: a mail problem must never turn it into an error.
        $this->notifyAdmins($booking);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your booking request has been received. We will contact you shortly.',
        ]);
    }

    public function index(): View
    {
        $settings     = SiteSetting::pluck('value', 'key')->toArray();
        $services     = Service::where('is_active', true)->orderBy('order')->get();
        $testimonials = Testimonial::where('is_approved', true)->orderBy('order')->get();

        // Strict dedupe: one card per unique member name
        $team = TeamMember::where('is_active', true)
            ->orderBy('order')
            ->get()
            ->unique(fn ($m) => mb_strtolower(trim($m->name)))
            ->values();

            // Pick the Business Support Officer for the hero figure, fallback to the first active team member
        $heroMember = $team->first(function ($m) {
            return stripos($m->role, 'business support') !== false
                || stripos($m->role, 'support officer') !== false;
        }) ?? $team->first();

        return view('home.landing-page', compact('settings', 'services', 'team', 'testimonials', 'heroMember'));
    }

    private function notifyAdmins(Booking $booking): void
    {
        $admins = User::role(['super_admin', 'admin'])
            ->whereNotNull('email')
            ->where('is_active', true)
            ->pluck('email')
            ->unique();

        foreach ($admins as $adminEmail) {
            try {
                Mail::to($adminEmail)->send(new NewBookingNotification($booking));
            } catch (\Throwable $e) {
                Log::warning('Booking notification failed', [
                    'booking_id' => $booking->id,
                    'to'         => $adminEmail,
                    'error'      => $e->getMessage(),
                ]);
            }
        }
    }
}