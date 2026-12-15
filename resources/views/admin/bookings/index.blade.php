@extends('layouts.admin')

@section('title', 'Bookings')
@section('page_title', 'Client Bookings')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Bookings</li>
@endsection

@section('content')
    <!-- Statistic Cards -->
    <div class="row g-5 g-xl-10 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Total Bookings</span>
                            <span class="fs-2x fw-bold text-gray-800" id="statTotal">{{ $stats['total'] }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-primary">
                            <i class="ki-duotone ki-calendar-8 fs-2x text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Pending</span>
                            <span class="fs-2x fw-bold text-gray-800" id="statPending">{{ $stats['pending'] }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-warning">
                            <i class="ki-duotone ki-time fs-2x text-warning"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Confirmed</span>
                            <span class="fs-2x fw-bold text-gray-800" id="statConfirmed">{{ $stats['confirmed'] }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-info">
                            <i class="ki-duotone ki-check-circle fs-2x text-info"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Completed</span>
                            <span class="fs-2x fw-bold text-gray-800" id="statCompleted">{{ $stats['completed'] }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-success">
                            <i class="ki-duotone ki-check fs-2x text-success"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-flush">
        <div class="card-header mt-6">
            <div class="card-title">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center position-relative">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5"><span class="path1"></span><span class="path2"></span></i>
                        <input type="text" id="searchInput" class="form-control form-control-solid w-250px ps-13" placeholder="Search name, email..." />
                    </div>
                    <select id="statusFilter" class="form-select form-select-solid w-150px">
                        <option value="all">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="card-toolbar">
                <span class="badge badge-light-primary fs-7 py-3 px-5" id="totalBadge">0 Bookings</span>
            </div>
        </div>

        <div class="card-body pt-0">
            <div id="loadingSpinner" class="text-center py-10">
                <div class="spinner-border text-primary" role="status"></div>
            </div>

            <div id="tableContainer" class="d-none">
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                        <thead>
                            <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                                <th class="min-w-150px">Client Info</th>
                                <th class="min-w-150px">Contact</th>
                                <th class="min-w-150px">Service / Date</th>
                                <th class="min-w-100px">Status</th>
                                <th class="text-end min-w-150px">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody" class="fw-semibold text-gray-600"></tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-5">
                    <div id="paginationInfo" class="text-muted"></div>
                    <nav><ul class="pagination m-0" id="pagination"></ul></nav>
                </div>
            </div>

            <div id="noDataMessage" class="text-center py-10 d-none">
                <i class="ki-duotone ki-search-list fs-5tx text-muted mb-4 d-block"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                <h4 class="fw-bold text-gray-800 mb-2">No bookings found</h4>
                <p class="text-muted">When clients submit the form, they will appear here.</p>
            </div>
        </div>
    </div>

    {{-- Booking Details Modal --}}
    <div class="modal fade" id="kt_modal_view_booking" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold">Booking Details</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 my-7">
                    <div class="d-flex flex-column gap-5">
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Client Name</span>
                            <span class="fw-bold text-gray-800" id="view_full_name">-</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Organization</span>
                            <span class="fw-semibold text-gray-800" id="view_organization">-</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Email</span>
                            <span class="fw-semibold text-gray-800" id="view_email">-</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Phone</span>
                            <span class="fw-semibold text-gray-800" id="view_phone">-</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Service Interested In</span>
                            <span class="fw-semibold text-gray-800" id="view_service">-</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Preferred Date</span>
                            <span class="fw-semibold text-gray-800" id="view_date">-</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom pb-3">
                            <span class="text-gray-500 fw-semibold">Status</span>
                            <span id="view_status">-</span>
                        </div>
                        <div>
                            <div class="text-gray-500 fw-semibold mb-2">Message</div>
                            <div class="p-4 bg-light rounded text-gray-800 fs-6" id="view_message" style="white-space: pre-wrap;">-</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentPage = 1;
    let currentSearch = '';
    let currentStatus = 'all';
    let bookingsCache = {};

    document.addEventListener('DOMContentLoaded', () => {
        loadBookings();

        document.getElementById('searchInput').addEventListener('input', (e) => {
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => {
                currentSearch = e.target.value;
                currentPage = 1;
                loadBookings();
            }, 500);
        });

        document.getElementById('statusFilter').addEventListener('change', (e) => {
            currentStatus = e.target.value;
            currentPage = 1;
            loadBookings();
        });
    });

    function updateStatsFromData(rows, total) {
        let pending = 0, confirmed = 0, completed = 0;
        rows.forEach(b => {
            if (b.status === 'pending') pending++;
            if (b.status === 'confirmed') confirmed++;
            if (b.status === 'completed') completed++;
        });
        document.getElementById('statTotal').innerText = total;
        document.getElementById('statPending').innerText = pending;
        document.getElementById('statConfirmed').innerText = confirmed;
        document.getElementById('statCompleted').innerText = completed;
    }

    function loadBookings() {
        document.getElementById('loadingSpinner').classList.remove('d-none');
        document.getElementById('tableContainer').classList.add('d-none');
        document.getElementById('noDataMessage').classList.add('d-none');

        const params = new URLSearchParams({
            page: currentPage,
            search: currentSearch,
            status: currentStatus
        });

        fetch(`{{ route('admin.bookings.data') }}?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('loadingSpinner').classList.add('d-none');
            document.getElementById('totalBadge').innerText = `${data.total} Bookings`;

            updateStatsFromData(data.data || [], data.total || 0);

            if (!data.data || data.data.length === 0) {
                document.getElementById('noDataMessage').classList.remove('d-none');
                return;
            }

            document.getElementById('tableContainer').classList.remove('d-none');
            renderTable(data.data);
            renderPagination(data);
        })
        .catch(err => {
            document.getElementById('loadingSpinner').classList.add('d-none');
            window.showToast('error', 'Failed to load bookings');
        });
    }

    function renderTable(bookings) {
        const tbody = document.getElementById('tableBody');
        tbody.innerHTML = '';
        bookingsCache = {};

        bookings.forEach(b => {
            bookingsCache[b.id] = b;
            const date = b.preferred_date ? new Date(b.preferred_date).toLocaleDateString() : 'Any date';

            let statusBadge = '';
            if (b.status === 'pending') statusBadge = '<span class="badge badge-light-warning">Pending</span>';
            if (b.status === 'confirmed') statusBadge = '<span class="badge badge-light-primary">Confirmed</span>';
            if (b.status === 'completed') statusBadge = '<span class="badge badge-light-success">Completed</span>';
            if (b.status === 'cancelled') statusBadge = '<span class="badge badge-light-danger">Cancelled</span>';

            tbody.innerHTML += `
                <tr>
                    <td>
                        <div class="fw-bold text-gray-800">${escapeHtml(b.full_name)}</div>
                        <div class="text-muted fs-7">${escapeHtml(b.organization || 'Individual')}</div>
                    </td>
                    <td>
                        <div class="fs-7"><i class="ki-duotone ki-sms fs-5 me-1 text-gray-500"></i> ${escapeHtml(b.email)}</div>
                        <div class="fs-7 mt-1"><i class="ki-duotone ki-call fs-5 me-1 text-gray-500"></i> ${escapeHtml(b.phone)}</div>
                    </td>
                    <td>
                        <div class="fw-semibold fs-7">${escapeHtml(b.service_interested_in || 'General Inquiry')}</div>
                        <div class="text-muted fs-8 mt-1"><i class="ki-duotone ki-calendar fs-5 me-1"></i> ${date}</div>
                    </td>
                    <td>${statusBadge}</td>
                    <td class="text-end">
                        <div class="d-inline-flex align-items-center gap-2">
                            <button class="btn btn-sm btn-icon btn-light" onclick="viewBooking(${b.id})" title="View Details">
                                <i class="ki-duotone ki-eye fs-3 text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            </button>

                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon btn-light" type="button" data-bs-toggle="dropdown" title="Change Status">
                                    <i class="ki-duotone ki-arrows-circle fs-3 text-warning"><span class="path1"></span><span class="path2"></span></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); updateStatus(${b.id}, 'pending')">Pending</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); updateStatus(${b.id}, 'confirmed')">Confirm</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="event.preventDefault(); updateStatus(${b.id}, 'completed')">Complete</a></li>
                                    <li><a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); updateStatus(${b.id}, 'cancelled')">Cancel</a></li>
                                </ul>
                            </div>

                            <button class="btn btn-sm btn-icon btn-light" onclick="deleteBooking(${b.id})" title="Delete">
                                <i class="ki-duotone ki-trash fs-3 text-danger"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });
    }

    window.viewBooking = function(id) {
        const b = bookingsCache[id];
        if (!b) return;

        document.getElementById('view_full_name').innerText = b.full_name || '-';
        document.getElementById('view_organization').innerText = b.organization || 'Individual';
        document.getElementById('view_email').innerText = b.email || '-';
        document.getElementById('view_phone').innerText = b.phone || '-';
        document.getElementById('view_service').innerText = b.service_interested_in || 'General Inquiry';
        document.getElementById('view_date').innerText = b.preferred_date ? new Date(b.preferred_date).toLocaleDateString() : 'Any date';
        document.getElementById('view_message').innerText = b.message || 'No message provided';

        let statusBadge = '';
        if (b.status === 'pending') statusBadge = '<span class="badge badge-light-warning">Pending</span>';
        if (b.status === 'confirmed') statusBadge = '<span class="badge badge-light-primary">Confirmed</span>';
        if (b.status === 'completed') statusBadge = '<span class="badge badge-light-success">Completed</span>';
        if (b.status === 'cancelled') statusBadge = '<span class="badge badge-light-danger">Cancelled</span>';
        document.getElementById('view_status').innerHTML = statusBadge;

        new bootstrap.Modal(document.getElementById('kt_modal_view_booking')).show();
    };

    function renderPagination(data) {
        const el = document.getElementById('pagination');
        const info = document.getElementById('paginationInfo');
        el.innerHTML = '';
        info.innerText = `Showing ${data.from || 0} to ${data.to || 0} of ${data.total} entries`;

        const addPage = (page, text, isActive = false, isDisabled = false) => {
            el.innerHTML += `
                <li class="page-item ${isActive ? 'active' : ''} ${isDisabled ? 'disabled' : ''}">
                    <a class="page-link" href="#" onclick="event.preventDefault(); changePage(${page})">${text}</a>
                </li>
            `;
        };

        addPage(data.current_page - 1, 'Previous', false, !data.prev_page_url);
        addPage(data.current_page, data.current_page, true);
        addPage(data.current_page + 1, 'Next', false, !data.next_page_url);
    }

    window.changePage = (page) => { currentPage = page; loadBookings(); };

    window.updateStatus = (id, status) => {
        fetch(`/admin/bookings/${id}/status`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
            body: JSON.stringify({ status })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message);
                loadBookings();
            }
        });
    };

    window.deleteBooking = (id) => {
        if (!confirm('Delete this booking permanently?')) return;
        fetch(`/admin/bookings/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message);
                loadBookings();
            }
        });
    };

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>
@endpush