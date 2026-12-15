@extends('layouts.admin')

@section('title', 'Landing Page Settings')
@section('page_title', 'Landing Page Content')

@section('breadcrumb')
    <li class="breadcrumb-item text-muted">
        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">Home</a>
    </li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Website Content</li>
    <li class="breadcrumb-item"><span class="bullet bg-gray-500 w-5px h-2px"></span></li>
    <li class="breadcrumb-item text-muted">Landing Page</li>
@endsection

@section('content')
    <form id="landingPageForm">
        @csrf

        <div class="row g-5">

            <!-- Hero Section -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header"><div class="card-title"><h2>Hero Section</h2></div></div>
                    <div class="card-body">
                        <div class="mb-10">
                            <label class="required fw-semibold fs-6 mb-2">Main Headline</label>
                            <textarea name="settings[hero_headline]" class="form-control form-control-solid" rows="3">{{ $settings['hero_headline'] ?? "Because mental\nhealth matters..." }}</textarea>
                            <div class="text-muted fs-7 mt-1">Use line breaks to split the headline. The second line is highlighted in berry color.</div>
                        </div>
                        <div class="mb-10">
                            <label class="fw-semibold fs-6 mb-2">Sub-text (Tagline)</label>
                            <input type="text" name="settings[hero_subtext]" class="form-control form-control-solid" value="{{ $settings['hero_subtext'] ?? 'Kim Inspirations · Mental health & wellbeing' }}" />
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Primary Button Label</label>
                                <input type="text" name="settings[hero_btn_primary]" class="form-control form-control-solid" value="{{ $settings['hero_btn_primary'] ?? 'Book Now' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Secondary Button Label</label>
                                <input type="text" name="settings[hero_btn_secondary]" class="form-control form-control-solid" value="{{ $settings['hero_btn_secondary'] ?? 'Our services' }}" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Phase 1 (top of scroll)</label>
                                <input type="text" name="settings[hero_phase_1]" class="form-control form-control-solid" value="{{ $settings['hero_phase_1'] ?? 'Stress scatters the mind.' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Phase 2</label>
                                <input type="text" name="settings[hero_phase_2]" class="form-control form-control-solid" value="{{ $settings['hero_phase_2'] ?? 'Awareness gathers the pieces.' }}" />
                            </div>
                        </div>
                        <div class="row mt-5">
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Phase 3</label>
                                <input type="text" name="settings[hero_phase_3]" class="form-control form-control-solid" value="{{ $settings['hero_phase_3'] ?? 'Support brings it into shape.' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Phase 4 (bottom of scroll)</label>
                                <input type="text" name="settings[hero_phase_4]" class="form-control form-control-solid" value="{{ $settings['hero_phase_4'] ?? 'Balance: a mind at ease.' }}" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Heartbeat -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header"><div class="card-title"><h2>Our Heartbeat</h2></div></div>
                    <div class="card-body">
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Label</label>
                            <input type="text" name="settings[heartbeat_label]" class="form-control form-control-solid" value="{{ $settings['heartbeat_label'] ?? 'Our heartbeat' }}" />
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Title</label>
                            <input type="text" name="settings[heartbeat_title]" class="form-control form-control-solid" value="{{ $settings['heartbeat_title'] ?? 'Promoting mental wellbeing, inspiring healthier lives.' }}" />
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Description (Rich Text)</label>
                            <textarea id="heartbeat_editor" name="settings[heartbeat_description]" class="form-control">{{ $settings['heartbeat_description'] ?? 'Kim Inspirations is a mental health and wellbeing consultancy committed to promoting emotional, psychological and social wellbeing among individuals, organisations and communities.' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Our Approach -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header"><div class="card-title"><h2>Our Approach</h2></div></div>
                    <div class="card-body">
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Label</label>
                            <input type="text" name="settings[approach_label]" class="form-control form-control-solid" value="{{ $settings['approach_label'] ?? 'Our approach' }}" />
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Title</label>
                            <input type="text" name="settings[approach_title]" class="form-control form-control-solid" value="{{ $settings['approach_title'] ?? 'Awareness. Prevention. Support. Empowerment.' }}" />
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Description (Rich Text)</label>
                            <textarea id="approach_editor" name="settings[approach_description]" class="form-control">{{ $settings['approach_description'] ?? '<p>Four principles that guide every programme we design, from the first conversation to lasting resilience.</p>' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Headings -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header"><div class="card-title"><h2>Section Headings</h2></div></div>
                    <div class="card-body">
                        <div class="row mb-5">
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Services Heading</label>
                                <input type="text" name="settings[services_title]" class="form-control form-control-solid" value="{{ $settings['services_title'] ?? 'What we do' }}" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-semibold fs-6 mb-2">Services Scroll Hint</label>
                                <input type="text" name="settings[services_hint]" class="form-control form-control-solid" value="{{ $settings['services_hint'] ?? 'Scroll to deal the next card' }}" />
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Team Heading</label>
                            <input type="text" name="settings[team_title]" class="form-control form-control-solid" value="{{ $settings['team_title'] ?? 'The people behind the work' }}" />
                        </div>
                        <div class="row mb-5">
                            <div class="col-md-4">
                                <label class="fw-semibold fs-6 mb-2">Voices Label</label>
                                <input type="text" name="settings[voices_label]" class="form-control form-control-solid" value="{{ $settings['voices_label'] ?? 'Voices' }}" />
                            </div>
                            <div class="col-md-8">
                                <label class="fw-semibold fs-6 mb-2">Voices Heading</label>
                                <input type="text" name="settings[voices_title]" class="form-control form-control-solid" value="{{ $settings['voices_title'] ?? 'Healthier minds, in their own words.' }}" />
                            </div>
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Voices Caption</label>
                            <input type="text" name="settings[voices_caption]" class="form-control form-control-solid" value="{{ $settings['voices_caption'] ?? 'Tap a face to hear their story' }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Final CTA -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header"><div class="card-title"><h2>Final Call to Action</h2></div></div>
                    <div class="card-body">
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">CTA Headline (Rich Text)</label>
                            <textarea id="cta_editor" name="settings[cta_headline]" class="form-control">{{ $settings['cta_headline'] ?? "Let's create healthier minds and better lives together." }}</textarea>
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Highlighted Phrase (colored berry)</label>
                            <input type="text" name="settings[cta_highlight]" class="form-control form-control-solid" value="{{ $settings['cta_highlight'] ?? 'better lives' }}" />
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Footer Tagline</label>
                            <input type="text" name="settings[footer_tagline]" class="form-control form-control-solid" value="{{ $settings['footer_tagline'] ?? 'Because Mental Health Matters.' }}" />
                        </div>
                        <div class="mb-5">
                            <label class="fw-semibold fs-6 mb-2">Meta Description (SEO)</label>
                            <textarea name="settings[meta_description]" class="form-control form-control-solid" rows="2">{{ $settings['meta_description'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Details -->
            <div class="col-xl-12">
                <div class="card card-flush mb-5">
                    <div class="card-header"><div class="card-title"><h2>Contact Details</h2></div></div>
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
<script src="https://cdn.jsdelivr.net/npm/tinymce@7/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    const richEditors = [];

    document.addEventListener('DOMContentLoaded', function () {
        const commonConfig = {
            height: 300,
            menubar: false,
            branding: false,
            promotion: false,
            statusbar: false,
            plugins: 'lists link table code wordcount',
            toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link | alignleft aligncenter alignright | removeformat | code',
            content_style: `body { font-family: 'Space Grotesk', system-ui, sans-serif; font-size: 16px; line-height: 1.7; padding: 16px; color: #4F4160; }`,
            setup: (editor) => {
                editor.on('init', () => richEditors.push(editor));
            }
        };

        ['approach_editor', 'heartbeat_editor', 'cta_editor'].forEach(id => {
            const el = document.getElementById(id);
            if (el) tinymce.init({ ...commonConfig, target: el });
        });
    });

    document.getElementById('landingPageForm').addEventListener('submit', function (e) {
        e.preventDefault();

        // Sync all TinyMCE editors back to their textareas
        richEditors.forEach(ed => ed.save());
        if (typeof tinymce !== 'undefined') {
            tinymce.triggerSave();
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