@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-500 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Overview</li>
@endsection

@section('content')
    <!-- Welcome Banner & Filter -->
    <div class="row g-5 gx-xl-10 mb-5 mb-xl-10">
        <div class="col-12">
            <div class="card card-flush bg-light-primary">
                <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h3 class="card-title text-primary fw-bold fs-2 mb-2">Welcome back, {{ auth()->user()->name }}!</h3>
                        <p class="text-gray-700 fw-semibold fs-6 mb-0">Here is a quick snapshot of what's happening on Kim Inspirations.</p>
                    </div>
                    <div>
                        <select id="dateFilter" class="form-select form-select-solid w-200px">
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="7days" selected>Last 7 Days</option>
                            <option value="28days">Past Month (28 days)</option>
                            <option value="3months">Last 3 Months</option>
                            <option value="6months">Last 6 Months</option>
                            <option value="all">All Time</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-5 gx-xl-10 mb-5 mb-xl-10">
        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="symbol symbol-45px symbol-circle bg-light-info">
                            <i class="ki-duotone ki-notepad-edit fs-2x text-info"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                        <span class="fs-2x fw-bold text-gray-800" id="stat-posts">{{ number_format($stats['total_posts']) }}</span>
                    </div>
                    <div class="text-gray-500 fw-semibold fs-7">Total Blog Posts</div>
                    <div class="text-muted fs-8 mt-1"><span id="stat-views">{{ number_format($stats['total_views']) }}</span> total views</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="symbol symbol-45px symbol-circle bg-light-warning">
                            <i class="ki-duotone ki-calendar-8 fs-2x text-warning"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                        <span class="fs-2x fw-bold text-gray-800" id="stat-bookings">{{ number_format($stats['total_bookings']) }}</span>
                    </div>
                    <div class="text-gray-500 fw-semibold fs-7">Total Bookings</div>
                    <div class="text-danger fs-8 mt-1"><span id="stat-pending">{{ $stats['pending_bookings'] }}</span> pending approval</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="symbol symbol-45px symbol-circle bg-light-success">
                            <i class="ki-duotone ki-message-text-2 fs-2x text-success"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                        <span class="fs-2x fw-bold text-gray-800" id="stat-testimonials">{{ number_format($stats['total_testimonials']) }}</span>
                    </div>
                    <div class="text-gray-500 fw-semibold fs-7">Approved Testimonials</div>
                    <div class="text-muted fs-8 mt-1">Showing on the website</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="symbol symbol-45px symbol-circle bg-light-primary">
                            <i class="ki-duotone ki-people fs-2x text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                        </div>
                        <span class="fs-2x fw-bold text-gray-800" id="stat-team">{{ number_format($stats['total_team']) }}</span>
                    </div>
                    <div class="text-gray-500 fw-semibold fs-7">Team Members</div>
                    <div class="text-muted fs-8 mt-1">Listed on the landing page</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Row -->
    <div class="row g-5 gx-xl-10">
        <!-- ... (Keep your existing Recent Bookings and Recent Articles tables exactly as they are) ... -->
        <!-- Recent Bookings Table -->
        <div class="col-xl-6">
            <div class="card card-flush h-100">
                <div class="card-header pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-800">Recent Bookings</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">Latest consultation requests</span>
                    </h3>
                    <div class="card-toolbar">
                        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-light-primary">View All</a>
                    </div>
                </div>
                <div class="card-body pt-5">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                            <tbody class="fw-semibold text-gray-600">
                                @forelse($recent_bookings as $booking)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-40px symbol-circle bg-light me-3">
                                                    <span class="symbol-label fs-5">{{ substr($booking->full_name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="text-gray-800 text-hover-primary fs-6 fw-bold">{{ $booking->full_name }}</div>
                                                    <span class="text-muted fw-semibold d-block fs-7">{{ $booking->service_interested_in ?? 'General Inquiry' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            @if($booking->status === 'pending')
                                                <span class="badge badge-light-warning">Pending</span>
                                            @elseif($booking->status === 'confirmed')
                                                <span class="badge badge-light-primary">Confirmed</span>
                                            @elseif($booking->status === 'completed')
                                                <span class="badge badge-light-success">Completed</span>
                                            @else
                                                <span class="badge badge-light-danger">Cancelled</span>
                                            @endif
                                            <div class="text-muted fs-8 mt-1">{{ $booking->created_at->diffForHumans() }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-5">No recent bookings.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Blog Posts Table -->
        <div class="col-xl-6">
            <div class="card card-flush h-100">
                <div class="card-header pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bold text-gray-800">Recent Articles</span>
                        <span class="text-muted mt-1 fw-semibold fs-7">Latest insights and posts</span>
                    </h3>
                    <div class="card-toolbar">
                        <a href="{{ route('admin.blog.index') }}" class="btn btn-sm btn-light-primary">View All</a>
                    </div>
                </div>
                <div class="card-body pt-5">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-4 mb-0">
                            <tbody class="fw-semibold text-gray-600">
                                @forelse($recent_posts as $post)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($post->featured_image)
                                                    <img src="{{ asset('storage/'.$post->featured_image) }}" class="rounded me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                                @else
                                                    <div class="symbol symbol-40px symbol-circle bg-light-info me-3">
                                                        <i class="ki-duotone ki-notepad-edit fs-3 text-info"><span class="path1"></span><span class="path2"></span></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="text-gray-800 text-hover-primary fs-6 fw-bold text-truncate" style="max-width: 200px;">{{ $post->title }}</div>
                                                    <span class="text-muted fw-semibold d-block fs-7">{{ $post->views }} Views</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            @if($post->is_published)
                                                <span class="badge badge-light-success">Published</span>
                                            @else
                                                <span class="badge badge-light-warning">Draft</span>
                                            @endif
                                            <div class="text-muted fs-8 mt-1">{{ $post->created_at->format('M d, Y') }}</div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-5">No recent posts.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filter = document.getElementById('dateFilter');
        
        filter.addEventListener('change', function() {
            const range = this.value;
            
            // Optional: show a slight loading state
            document.querySelectorAll('.fs-2x').forEach(el => el.style.opacity = '0.5');

            fetch(`{{ route('admin.dashboard.stats') }}?range=${range}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                // Update DOM
                document.getElementById('stat-posts').innerText = new Intl.NumberFormat().format(data.total_posts);
                document.getElementById('stat-views').innerText = new Intl.NumberFormat().format(data.total_views);
                document.getElementById('stat-bookings').innerText = new Intl.NumberFormat().format(data.total_bookings);
                document.getElementById('stat-pending').innerText = data.pending_bookings;
                document.getElementById('stat-testimonials').innerText = new Intl.NumberFormat().format(data.total_testimonials);
                document.getElementById('stat-team').innerText = new Intl.NumberFormat().format(data.total_team);
                
                // Reset opacity
                document.querySelectorAll('.fs-2x').forEach(el => el.style.opacity = '1');
            })
            .catch(err => {
                console.error('Failed to load stats', err);
                document.querySelectorAll('.fs-2x').forEach(el => el.style.opacity = '1');
                window.showToast?.('error', 'Failed to update statistics');
            });
        });
    });
</script>
@endpush