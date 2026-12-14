@extends('layouts.admin')

@section('title', 'Testimonials Manager')
@section('page_title', 'Testimonials')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Website Content</li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Testimonials</li>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            <div class="card-title">
                <h2>Client Voices</h2>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" onclick="openAddModal()">
                    <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i> Add Testimonial
                </button>
            </div>
        </div>
        
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="min-w-150px">Client</th>
                            <th class="min-w-300px">Quote</th>
                            <th class="min-w-100px">Status</th>
                            <th class="text-end min-w-150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @forelse($testimonials as $testimonial)
                            <tr>
                                <td>
                                    <div class="fw-bold text-gray-800">{{ $testimonial->client_name }}</div>
                                    <div class="text-muted fs-7">{{ $testimonial->client_title ?? 'Client' }}</div>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 400px;" title="{{ $testimonial->quote }}">
                                        "{{ $testimonial->quote }}"
                                    </div>
                                </td>
                                <td>
                                    @if($testimonial->is_approved)
                                        <span class="badge badge-light-success">Approved</span>
                                    @else
                                        <span class="badge badge-light-warning">Pending Approval</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick='openEditModal(@json($testimonial))' title="Edit">
                                        <i class="ki-duotone ki-setting-3 fs-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick="toggleApproval({{ $testimonial->id }})" title="Approve/Unapprove">
                                        <i class="ki-duotone ki-{{ $testimonial->is_approved ? 'cross-circle' : 'check-circle' }} fs-3 {{ $testimonial->is_approved ? 'text-danger' : 'text-success' }}">
                                            <span class="path1"></span><span class="path2"></span>
                                        </i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light" onclick="deleteTestimonial({{ $testimonial->id }})" title="Delete">
                                        <i class="ki-duotone ki-trash fs-3 text-danger"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-muted">No testimonials found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="testimonialModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Add Testimonial</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 my-7">
                    <form id="testimonialForm">
                        @csrf
                        <input type="hidden" id="testimonial_id">
                        <input type="hidden" id="method" value="POST">
                        
                        <div class="row mb-7">
                            <div class="col-md-6">
                                <label class="required fw-semibold fs-6 mb-2">Client Name</label>
                                <input type="text" class="form-control form-control-solid" name="client_name" id="client_name" required />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Client Title (Optional)</label>
                                <input type="text" class="form-control form-control-solid" name="client_title" id="client_title" placeholder="e.g. HR Manager" />
                            </div>
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Quote</label>
                            <textarea class="form-control form-control-solid" name="quote" id="quote" rows="4" required></textarea>
                        </div>
                        
                        <div class="text-center pt-15">
                            <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="saveBtn">
                                <span class="indicator-label">Save</span>
                                <span class="indicator-progress">Please wait... 
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const modalEl = document.getElementById('testimonialModal');
    const modal = new bootstrap.Modal(modalEl);

    function openAddModal() {
        document.getElementById('testimonialForm').reset();
        document.getElementById('testimonial_id').value = '';
        document.getElementById('method').value = 'POST';
        document.getElementById('modalTitle').innerText = 'Add Testimonial';
        modal.show();
    }

    function openEditModal(testimonial) {
        document.getElementById('testimonialForm').reset();
        document.getElementById('testimonial_id').value = testimonial.id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('modalTitle').innerText = 'Edit Testimonial';
        
        document.getElementById('client_name').value = testimonial.client_name;
        document.getElementById('client_title').value = testimonial.client_title || '';
        document.getElementById('quote').value = testimonial.quote;
        
        modal.show();
    }

    document.getElementById('testimonialForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('saveBtn');
        window.showButtonSpinner(btn);

        const id = document.getElementById('testimonial_id').value;
        const method = document.getElementById('method').value;
        const url = method === 'POST' 
            ? '{{ route("admin.testimonials.store") }}' 
            : `/admin/testimonials/${id}`;

        const formData = new FormData(this);
        if (method === 'PUT') {
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message);
                modal.hide();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                window.showToast('error', data.message);
            }
        })
        .catch(err => window.showToast('error', 'Something went wrong.'))
        .finally(() => window.hideButtonSpinner(btn));
    });

    function toggleApproval(id) {
        fetch(`/admin/testimonials/${id}/toggle`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', 'Status updated');
                setTimeout(() => window.location.reload(), 500);
            }
        });
    }

    function deleteTestimonial(id) {
        if (!confirm('Are you sure you want to delete this testimonial?')) return;
        
        fetch(`/admin/testimonials/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message);
                setTimeout(() => window.location.reload(), 500);
            } else {
                window.showToast('error', data.message);
            }
        });
    }
</script>
@endpush