@extends('layouts.admin')

@section('title', 'Team Manager')
@section('page_title', 'Team Members')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Website Content</li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Team Members</li>
@endsection

@section('content')
    <div class="card card-flush">
        <div class="card-header mt-6">
            <div class="card-title">
                <h2>People Behind the Work</h2>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" onclick="openAddModal()">
                    <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i> Add Member
                </button>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="min-w-50px">Photo</th>
                            <th class="min-w-150px">Name</th>
                            <th class="min-w-150px">Role</th>
                            <th class="min-w-100px">Status</th>
                            <th class="text-end min-w-150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @forelse($team as $member)
                            <tr>
                                <td>
                                    @php
                                        $imgSrc = null;
                                        if ($member->image_path) {
                                            $imgSrc = str_starts_with($member->image_path, 'team/')
                                                ? asset('storage/' . $member->image_path)
                                                : asset($member->image_path);
                                        }
                                    @endphp
                                    @if($imgSrc)
                                        <img src="{{ $imgSrc }}" alt="{{ $member->name }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="symbol symbol-50px symbol-circle bg-light-primary">
                                            <span class="symbol-label fs-3">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-bold text-gray-800">{{ $member->name }}</td>
                                <td>{{ $member->role }}</td>
                                <td>
                                    <span class="badge {{ $member->is_active ? 'badge-light-success' : 'badge-light-danger' }}">
                                        {{ $member->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick='openEditModal(@json($member), "{{ $imgSrc }}")' title="Edit">
                                        <i class="ki-duotone ki-setting-3 fs-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick="toggleStatus({{ $member->id }})" title="Toggle Status">
                                        <i class="ki-duotone ki-{{ $member->is_active ? 'eye-slash' : 'eye' }} fs-3"><span class="path1"></span><span class="path2"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light" onclick="deleteMember({{ $member->id }})" title="Delete">
                                        <i class="ki-duotone ki-trash fs-3 text-danger"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-10 text-muted">No team members found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="teamModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Add Team Member</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 my-7">
                    <form id="teamForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="member_id">
                        <input type="hidden" id="method" value="POST">
                        <input type="hidden" name="remove_image" id="remove_image" value="0">

                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Full Name</label>
                            <input type="text" class="form-control form-control-solid" name="name" id="name" required />
                        </div>

                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Role / Title</label>
                            <input type="text" class="form-control form-control-solid" name="role" id="role" placeholder="e.g. Mental Health Specialist" required />
                        </div>

                        <div class="fv-row mb-7">
                            <label class="fw-semibold fs-6 mb-2">Photo (Max 2MB)</label>

                            {{-- Preview box --}}
                            <div id="imagePreviewWrap" class="mb-3 d-none">
                                <img id="imagePreview" src="" alt="Preview"
                                     class="rounded border"
                                     style="width: 110px; height: 110px; object-fit: cover;">
                                <button type="button" class="btn btn-sm btn-light-danger ms-2" id="removeImageBtn" onclick="clearImagePreview()">
                                    Remove
                                </button>
                            </div>

                            {{-- Fallback initial if no image --}}
                            <div id="imagePlaceholder" class="symbol symbol-50px symbol-circle bg-light-primary mb-3">
                                <span class="symbol-label fs-2" id="placeholderInitial">?</span>
                            </div>

                            <input type="file" class="form-control form-control-solid" name="image" id="image"
                                   accept="image/png, image/jpeg, image/webp"
                                   onchange="previewSelectedImage(event)" />
                            <div class="text-muted fs-7 mt-1">Leave blank to keep the existing photo when editing.</div>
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
    const modalEl = document.getElementById('teamModal');
    const modal = new bootstrap.Modal(modalEl);
    const previewWrap = document.getElementById('imagePreviewWrap');
    const previewImg = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const placeholderInitial = document.getElementById('placeholderInitial');
    const removeFlag = document.getElementById('remove_image');
    const fileInput = document.getElementById('image');
    let objectUrl = null;

    function revokeObjectUrl() {
        if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }
    }

    function showPreview(src) {
        if (src) {
            previewImg.src = src;
            previewWrap.classList.remove('d-none');
            placeholder.classList.add('d-none');
        } else {
            previewImg.removeAttribute('src');
            previewWrap.classList.add('d-none');
            placeholder.classList.remove('d-none');
        }
    }

    function previewSelectedImage(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;
        revokeObjectUrl();
        objectUrl = URL.createObjectURL(file);
        removeFlag.value = '0';
        showPreview(objectUrl);
    }

    function clearImagePreview() {
        revokeObjectUrl();
        fileInput.value = '';
        removeFlag.value = '1';
        showPreview('');
    }

    function openAddModal() {
        document.getElementById('teamForm').reset();
        document.getElementById('member_id').value = '';
        document.getElementById('method').value = 'POST';
        document.getElementById('modalTitle').innerText = 'Add Team Member';
        removeFlag.value = '0';
        placeholderInitial.textContent = '?';
        revokeObjectUrl();
        showPreview('');
        modal.show();
    }

    function openEditModal(member, currentImageUrl) {
        document.getElementById('teamForm').reset();
        document.getElementById('member_id').value = member.id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('modalTitle').innerText = 'Edit Team Member';

        document.getElementById('name').value = member.name;
        document.getElementById('role').value = member.role;

        removeFlag.value = '0';
        revokeObjectUrl();
        placeholderInitial.textContent = (member.name || '?').trim().charAt(0).toUpperCase();

        if (currentImageUrl) {
            showPreview(currentImageUrl);
        } else {
            showPreview('');
        }

        modal.show();
    }

    document.getElementById('teamForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('saveBtn');
        window.showButtonSpinner(btn);

        const id = document.getElementById('member_id').value;
        const method = document.getElementById('method').value;
        const url = method === 'POST'
            ? '{{ route("admin.team.store") }}'
            : `/admin/team/${id}`;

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
                revokeObjectUrl();
                setTimeout(() => window.location.reload(), 1000);
            } else {
                window.showToast('error', data.message);
            }
        })
        .catch(err => window.showToast('error', 'Something went wrong. Check console.'))
        .finally(() => window.hideButtonSpinner(btn));
    });

    function toggleStatus(id) {
        fetch(`/admin/team/${id}/toggle`, {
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

    function deleteMember(id) {
        if (!confirm('Are you sure you want to delete this team member?')) return;

        fetch(`/admin/team/${id}`, {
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

    modalEl.addEventListener('hidden.bs.modal', revokeObjectUrl);
</script>
@endpush