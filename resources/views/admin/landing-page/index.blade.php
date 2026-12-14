@extends('layouts.admin')

@section('title', 'Landing Page Settings')
@section('page_title', 'Landing Page Content')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-500 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Website Content</li>
    <li class="breadcrumb-item">
        <span class="bullet bg-gray-500 w-5px h-2px"></span>
    </li>
    <li class="breadcrumb-item text-muted">Landing Page</li>
@endsection

@section('content')
    <form id="landingPageForm">
        @csrf
        
        <div class="row g-5">
            <!-- Hero Section -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Hero Section</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-10">
                            <label class="required fw-semibold fs-6 mb-2">Main Headline</label>
                            <textarea name="settings[hero_headline]" class="form-control form-control-solid" rows="3">{{ $settings['hero_headline'] ?? "Because mental\nhealth matters..." }}</textarea>
                        </div>
                        <div class="mb-10">
                            <label class="fw-semibold fs-6 mb-2">Sub-text (Tagline)</label>
                            <input type="text" name="settings[hero_subtext]" class="form-control form-control-solid" value="{{ $settings['hero_subtext'] ?? 'Kim Inspirations · Mental health & wellbeing' }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Approach Section -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Our Approach (Rich Text)</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <label class="fw-semibold fs-6 mb-2">Approach Description</label>
                        <textarea id="approach_editor" name="settings[approach_description]" class="form-control">{{ $settings['approach_description'] ?? '<p>Four principles that guide every programme we design, from the first conversation to lasting resilience.</p>' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Contact & Footer Section -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Contact Details</h2>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <label class="fw-semibold fs-6 mb-2">Phone Number</label>
                                <input type="text" name="settings[contact_phone]" class="form-control form-control-solid" value="{{ $settings['contact_phone'] ?? '+256 751 805 111' }}" />
                            </div>
                            <div class="col-md-4">
                                <label class="fw-semibold fs-6 mb-2">WhatsApp Number</label>
                                <input type="text" name="settings[contact_whatsapp]" class="form-control form-control-solid" value="{{ $settings['contact_whatsapp'] ?? '+256 785 299 824' }}" />
                            </div>
                            <div class="col-md-4">
                                <label class="fw-semibold fs-6 mb-2">Email Address</label>
                                <input type="email" name="settings[contact_email]" class="form-control form-control-solid" value="{{ $settings['contact_email'] ?? 'benkconsult@gmail.com' }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="col-xl-12 text-end mb-10">
                <button type="submit" class="btn btn-primary" id="saveBtn">
                    <span class="indicator-label">Save All Changes</span>
                    <span class="indicator-progress">Please wait... 
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<!-- TinyMCE Classic Editor -->
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>

<script>
    let approachEditor = null;

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize TinyMCE for the rich text area
        tinymce.init({
            target: document.getElementById('approach_editor'),
            height: 400,
            menubar: false,
            branding: false,
            promotion: false,
            statusbar: false,
            plugins: 'lists link table code wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link | alignleft aligncenter alignright | removeformat | code',
            content_style: `body { font-family: 'Space Grotesk', system-ui, sans-serif; font-size: 16px; line-height: 1.7; padding: 16px; color: #4F4160; }`,
            setup: (editor) => {
                editor.on('init', () => {
                    approachEditor = editor;
                });
            }
        });
    });

    // Handle form submission
    document.getElementById('landingPageForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Sync TinyMCE content back to the textarea before submitting
        if (approachEditor) {
            approachEditor.save();
        }

        const btn = document.getElementById('saveBtn');
        window.showButtonSpinner(btn);

        const formData = new FormData(this);

        fetch('{{ route("admin.landing-page.update") }}', {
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
            } else {
                window.showToast('error', data.message);
            }
        })
        .catch(err => {
            window.showToast('error', 'Failed to save settings. Please try again.');
            console.error(err);
        })
        .finally(() => {
            window.hideButtonSpinner(btn);
        });
    });
</script>
@endpush