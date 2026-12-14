@extends('layouts.admin')

@section('title', 'Blog Manager')
@section('page_title', 'Blog Posts')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Blog</li>
@endsection

@section('content')
    <!-- Statistic Cards -->
    <div class="row g-5 g-xl-10 mb-5">
        <div class="col-xl-3">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Total Posts</span>
                            <span class="fs-2x fw-bold text-gray-800">{{ $posts->count() }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-primary">
                            <i class="ki-duotone ki-notepad-edit fs-2x text-primary"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Published</span>
                            <span class="fs-2x fw-bold text-gray-800">{{ $posts->where('is_published', true)->count() }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-success">
                            <i class="ki-duotone ki-check-circle fs-2x text-success"><span class="path1"></span><span class="path2"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Drafts</span>
                            <span class="fs-2x fw-bold text-gray-800">{{ $posts->where('is_published', false)->count() }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-warning">
                            <i class="ki-duotone ki-time fs-2x text-warning"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card card-flush h-xl-100">
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex flex-column">
                            <span class="text-gray-500 fs-7 fw-bold text-uppercase mb-2">Total Views</span>
                            <span class="fs-2x fw-bold text-gray-800">{{ number_format($posts->sum('views')) }}</span>
                        </div>
                        <div class="symbol symbol-50px symbol-circle bg-light-info">
                            <i class="ki-duotone ki-eye fs-2x text-info"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-flush">
        <div class="card-header mt-6">
            <div class="card-title">
                <h2>Insights & Articles</h2>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary" onclick="openAddModal()">
                    <i class="ki-duotone ki-plus-square fs-2"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i> Write Post
                </button>
            </div>
        </div>
        
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table align-middle table-row-dashed fs-6 gy-5 mb-0">
                    <thead>
                        <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                            <th class="min-w-200px">Title</th>
                            <th class="min-w-100px">Author</th>
                            <th class="min-w-100px">Status</th>
                            <th class="min-w-80px text-center">Views</th> <!-- Added Views Header -->
                            <th class="min-w-100px">Date</th>
                            <th class="text-end min-w-150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fw-semibold text-gray-600">
                        @forelse($posts as $post)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($post->featured_image)
                                            <img src="{{ asset('storage/'.$post->featured_image) }}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                        @endif
                                        <div>
                                            <div class="fw-bold text-gray-800">{{ $post->title }}</div>
                                            <div class="text-muted fs-8">/blog/{{ $post->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $post->author->name ?? 'Unknown' }}</td>
                                <td>
                                    <span class="badge {{ $post->is_published ? 'badge-light-success' : 'badge-light-warning' }}">
                                        {{ $post->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <!-- Added Views Data -->
                                <td class="text-center">
                                    <span class="badge badge-light-dark fs-7">
                                        {{ number_format($post->views) }}
                                    </span>
                                </td>
                                <td>{{ $post->published_at ? $post->published_at->format('M d, Y') : '-' }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick='openEditModal(@json($post))' title="Edit">
                                        <i class="ki-duotone ki-setting-3 fs-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light me-2" onclick="togglePublish({{ $post->id }})" title="Publish/Unpublish">
                                        <i class="ki-duotone ki-{{ $post->is_published ? 'eye-slash' : 'check-circle' }} fs-3 {{ $post->is_published ? 'text-warning' : 'text-success' }}"><span class="path1"></span><span class="path2"></span></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon btn-light" onclick="deletePost({{ $post->id }})" title="Delete">
                                        <i class="ki-duotone ki-trash fs-3 text-danger"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-10 text-muted">No blog posts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="blogModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Write Post</h2>
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>
                <div class="modal-body scroll-y mx-5 my-7">
                    <form id="blogForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="post_id">
                        <input type="hidden" id="method" value="POST">
                        
                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Post Title</label>
                            <input type="text" class="form-control form-control-solid" name="title" id="title" required />
                        </div>

                        <div class="row mb-7">
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Featured Image (Max 2MB)</label>
                                <input type="file" class="form-control form-control-solid" name="featured_image" accept="image/*" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Short Excerpt (SEO)</label>
                                <textarea class="form-control form-control-solid" name="excerpt" id="excerpt" rows="2"></textarea>
                            </div>
                        </div>
                        
                        <div class="fv-row mb-7">
                            <label class="required fw-semibold fs-6 mb-2">Content</label>
                            <textarea id="blog_editor" name="content" class="form-control"></textarea>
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
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    let editorInstance = null;
    const modalEl = document.getElementById('blogModal');
    const modal = new bootstrap.Modal(modalEl);

    tinymce.init({
        target: document.getElementById('blog_editor'),
        height: 500,
        menubar: false,
        plugins: 'lists link table code image',
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link image | alignleft aligncenter alignright | code',
        setup: (editor) => {
            editor.on('init', () => { editorInstance = editor; });
        }
    });

    function openAddModal() {
        document.getElementById('blogForm').reset();
        if(editorInstance) editorInstance.setContent('');
        document.getElementById('post_id').value = '';
        document.getElementById('method').value = 'POST';
        document.getElementById('modalTitle').innerText = 'Write Post';
        modal.show();
    }

    function openEditModal(post) {
        document.getElementById('blogForm').reset();
        document.getElementById('post_id').value = post.id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('modalTitle').innerText = 'Edit Post';
        
        document.getElementById('title').value = post.title;
        document.getElementById('excerpt').value = post.excerpt || '';
        
        // Sync TinyMCE content
        if(editorInstance) {
            editorInstance.setContent(post.content);
        }
        
        modal.show();
    }

    document.getElementById('blogForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if(editorInstance) editorInstance.save(); // Sync content to textarea

        const btn = document.getElementById('saveBtn');
        window.showButtonSpinner(btn);

        const id = document.getElementById('post_id').value;
        const method = document.getElementById('method').value;
        const url = method === 'POST' ? '{{ route("admin.blog.store") }}' : `/admin/blog/${id}`;

        const formData = new FormData(this);
        if (method === 'PUT') formData.append('_method', 'PUT');

        fetch(url, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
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

    function togglePublish(id) {
        fetch(`/admin/blog/${id}/toggle`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message);
                setTimeout(() => window.location.reload(), 1000);
            }
        });
    }

    function deletePost(id) {
        if (!confirm('Are you sure you want to delete this post?')) return;
        
        fetch(`/admin/blog/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.showToast('success', data.message);
                setTimeout(() => window.location.reload(), 1000);
            }
        });
    }
</script>
@endpush