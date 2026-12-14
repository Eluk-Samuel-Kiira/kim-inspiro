@extends('layouts.admin')

@section('title', 'Services Manager')
@section('page_title', 'Services Manager')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Website Content</li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Services</li>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            <div class="card-title">
                <h2>Landing Page Services</h2>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" onclick="openAddModal()">
                    <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i> Add Service
                </button>
            </div>
        </div>
        
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="min-w-50px">Order</th>
                            <th class="min-w-200px">Title & Description</th>
                            <th class="min-w-150px">Features</th>
                            <th class="min-w-100px">Theme</th>
                            <th class="min-w-100px">Status</th>
                            <th class="text-end min-w-150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @forelse($services as $service)
                            <tr>
                                <td>{{ $service->order }}</td>
                                <td>
                                    <div class="fw-bold text-gray-800">{{ $service->title }}</div>
                                    <div class="text-muted fs-7 text-truncate" style="max-width: 300px;">{{ $service->description }}</div>
                                </td>
                                <td>
                                    @if($service->features)
                                        @foreach($service->features as $feature)
                                            <span class="badge badge-light-info m-1">{{ $feature }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">None</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $service->theme === 'purple' ? 'badge-light-primary' : 'badge-light-secondary' }}">
                                        {{ ucfirst($service->theme) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $service->is_active ? 'badge-light-success' : 'badge-light-danger' }}">
                                        {{ $service->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick='openEditModal(@json($service))' title="Edit">
                                        <i class="ki-duotone ki-setting-3 fs-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick="toggleStatus({{ $service->id }})" title="Toggle Status">
                                        <i class="ki-duotone ki-{{ $service->is_active ? 'eye-slash' : 'eye' }} fs-3"><span class="path1"></span><span class="path2"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light" onclick="deleteService({{ $service->id }})" title="Delete">
                                        <i class="ki-duotone ki-trash fs-3 text-danger"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-muted">No services found. Add one to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="serviceModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Add Service</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 my-7">
                    <form id="serviceForm">
                        @csrf
                        <input type="hidden" id="service_id">
                        <input type="hidden" id="method" value="POST">
                        
                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Title</label>
                            <input type="text" class="form-control form-control-solid" name="title" id="title" required />
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Description</label>
                            <textarea class="form-control form-control-solid" name="description" id="description" rows="3" required></textarea>
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label class="fw-semibold fs-6 mb-2">Features (comma separated)</label>
                            <input type="text" class="form-control form-control-solid" name="features" id="features" placeholder="e.g. Self-assessment tools, A practical guide" />
                            <div class="text-muted fs-7 mt-1">Leave blank if no bullet points are needed.</div>
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Card Theme</label>
                            <select class="form-select form-select-solid" name="theme" id="theme" required>
                                <option value="light">Light (White background)</option>
                                <option value="purple">Purple (Dark background)</option>
                            </select>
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
    const modalEl = document.getElementById('serviceModal');
    const modal = new bootstrap.Modal(modalEl);

    function openAddModal() {
        document.getElementById('serviceForm').reset();
        document.getElementById('service_id').value = '';
        document.getElementById('method').value = 'POST';
        document.getElementById('modalTitle').innerText = 'Add Service';
        modal.show();
    }

    function openEditModal(service) {
        document.getElementById('serviceForm').reset();
        document.getElementById('service_id').value = service.id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('modalTitle').innerText = 'Edit Service';
        
        document.getElementById('title').value = service.title;
        document.getElementById('description').value = service.description;
        document.getElementById('theme').value = service.theme;
        
        // Join array back to string for the input field
        if (service.features && Array.isArray(service.features)) {
            document.getElementById('features').value = service.features.join(', ');
        } else {
            document.getElementById('features').value = '';
        }
        
        modal.show();
    }

    document.getElementById('serviceForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('saveBtn');
        window.showButtonSpinner(btn);

        const id = document.getElementById('service_id').value;
        const method = document.getElementById('method').value;
        const url = method === 'POST' 
            ? '{{ route("admin.services.store") }}' 
            : `/admin/services/${id}`;

        const formData = new FormData(this);
        // Laravel needs the _method field for PUT requests when using FormData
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
        .catch(err => window.showToast('error', 'Something went wrong. Check console.'))
        .finally(() => window.hideButtonSpinner(btn));
    });

    function toggleStatus(id) {
        fetch(`/admin/services/${id}/toggle`, {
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

    function deleteService(id) {
        if (!confirm('Are you sure you want to delete this service?')) return;
        
        fetch(`/admin/services/${id}`, {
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