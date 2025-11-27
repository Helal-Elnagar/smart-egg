@extends('dashboard::layouts.master')

@section('title', __('Landing Page Settings'))

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
    .icon-picker-modal {
        max-height: 500px;
        overflow-y: auto;
    }
    .icon-option {
        cursor: pointer;
        padding: 15px;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        transition: all 0.2s;
        text-align: center;
    }
    .icon-option:hover {
        background-color: #f8f9fa;
        border-color: #0d6efd;
    }
    .icon-option.selected {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    .icon-preview {
        font-size: 24px;
        margin-bottom: 5px;
    }
    .nav-tabs .nav-link {
        color: #6c757d;
    }
    .nav-tabs .nav-link.active {
        color: #0d6efd;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Landing Page Settings') }}</h3>
                </div>

                <form action="{{ route('dashboard.landing-settings.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-tabs px-3 pt-3" id="settingsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero" type="button" role="tab">
                                <i class="bi bi-image"></i> {{ __('Hero Section') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="features-tab" data-bs-toggle="tab" data-bs-target="#features" type="button" role="tab">
                                <i class="bi bi-star"></i> {{ __('Features') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab">
                                <i class="bi bi-graph-up"></i> {{ __('Stats Items') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="screens-tab" data-bs-toggle="tab" data-bs-target="#screens" type="button" role="tab">
                                <i class="bi bi-phone"></i> {{ __('App Screens') }}
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="colors-tab" data-bs-toggle="tab" data-bs-target="#colors" type="button" role="tab">
                                <i class="bi bi-palette"></i> {{ __('Colors') }}
                            </button>
                        </li>
                    </ul>

                    <!-- Tabs Content -->
                    <div class="tab-content p-4" id="settingsTabsContent">
                        <!-- Hero Section Tab -->
                        <div class="tab-pane fade show active" id="hero" role="tabpanel">
                            <h4 class="mb-4">{{ __('Hero Section') }}</h4>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Main Title (Arabic)') }}</label>
                                        <input type="text" name="hero_main_title[ar]" class="form-control @error('hero_main_title.ar') is-invalid @enderror"
                                               value="{{ old('hero_main_title.ar', $settings['hero_main_title']['ar'] ?? '') }}">
                                        @error('hero_main_title.ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Main Title (English)') }}</label>
                                        <input type="text" name="hero_main_title[en]" class="form-control @error('hero_main_title.en') is-invalid @enderror"
                                               value="{{ old('hero_main_title.en', $settings['hero_main_title']['en'] ?? '') }}">
                                        @error('hero_main_title.en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Second Title (Arabic)') }}</label>
                                        <textarea name="hero_second_title[ar]" rows="3" class="form-control @error('hero_second_title.ar') is-invalid @enderror">{{ old('hero_second_title.ar', $settings['hero_second_title']['ar'] ?? '') }}</textarea>
                                        @error('hero_second_title.ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Second Title (English)') }}</label>
                                        <textarea name="hero_second_title[en]" rows="3" class="form-control @error('hero_second_title.en') is-invalid @enderror">{{ old('hero_second_title.en', $settings['hero_second_title']['en'] ?? '') }}</textarea>
                                        @error('hero_second_title.en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Hero Image') }}</label>
                                @if($heroImage)
                                    <div class="mb-2">
                                        <img src="{{ $heroImage }}" alt="Hero Image" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" name="hero_image" class="form-control @error('hero_image') is-invalid @enderror" accept="image/*">
                                <small class="text-muted">{{ __('Recommended size: 1200x800px') }}</small>
                                @error('hero_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Download Section Image') }}</label>
                                @if(isset($downloadImage) && $downloadImage)
                                    <div class="mb-2">
                                        <img src="{{ $downloadImage }}" alt="Download Image" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" name="download_image" class="form-control @error('download_image') is-invalid @enderror" accept="image/*">
                                <small class="text-muted">{{ __('Recommended size: 600x800px') }}</small>
                                @error('download_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Features Section Tab -->
                        <div class="tab-pane fade" id="features" role="tabpanel">
                            <h4 class="mb-4">{{ __('Features Section') }}</h4>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Section Title (Arabic)') }}</label>
                                        <input type="text" name="features_section_title[ar]" class="form-control @error('features_section_title.ar') is-invalid @enderror"
                                               value="{{ old('features_section_title.ar', $settings['features_section_title']['ar'] ?? '') }}">
                                        @error('features_section_title.ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Section Title (English)') }}</label>
                                        <input type="text" name="features_section_title[en]" class="form-control @error('features_section_title.en') is-invalid @enderror"
                                               value="{{ old('features_section_title.en', $settings['features_section_title']['en'] ?? '') }}">
                                        @error('features_section_title.en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Section Subtitle (Arabic)') }}</label>
                                        <textarea name="features_section_subtitle[ar]" rows="2" class="form-control @error('features_section_subtitle.ar') is-invalid @enderror">{{ old('features_section_subtitle.ar', $settings['features_section_subtitle']['ar'] ?? '') }}</textarea>
                                        @error('features_section_subtitle.ar')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Section Subtitle (English)') }}</label>
                                        <textarea name="features_section_subtitle[en]" rows="2" class="form-control @error('features_section_subtitle.en') is-invalid @enderror">{{ old('features_section_subtitle.en', $settings['features_section_subtitle']['en'] ?? '') }}</textarea>
                                        @error('features_section_subtitle.en')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">{{ __('Features Image') }}</label>
                                @if($featuresImage)
                                    <div class="mb-2">
                                        <img src="{{ $featuresImage }}" alt="Features Image" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" name="features_image" class="form-control @error('features_image') is-invalid @enderror" accept="image/*">
                                <small class="text-muted">{{ __('Recommended size: 800x1000px') }}</small>
                                @error('features_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">{{ __('Features Items') }}</h5>
                            <div id="features-items">
                                @foreach($settings['features_items'] ?? [] as $index => $item)
                                    <div class="card mb-3 feature-item">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Icon') }}</label>
                                                        <div class="input-group">
                                                            <input type="text" name="features_items[{{ $index }}][icon]" class="form-control icon-input"
                                                                   value="{{ old("features_items.$index.icon", $item['icon'] ?? '') }}"
                                                                   placeholder="fa-user-plus" readonly>
                                                            <button type="button" class="btn btn-outline-secondary icon-picker-btn" data-target="features_items[{{ $index }}][icon]">
                                                                <i class="fas {{ $item['icon'] ?? 'fa-icons' }}"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Title (Arabic)') }}</label>
                                                        <input type="text" name="features_items[{{ $index }}][title][ar]" class="form-control"
                                                               value="{{ old("features_items.$index.title.ar", $item['title']['ar'] ?? '') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Title (English)') }}</label>
                                                        <input type="text" name="features_items[{{ $index }}][title][en]" class="form-control"
                                                               value="{{ old("features_items.$index.title.en", $item['title']['en'] ?? '') }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Stats Items Tab -->
                        <div class="tab-pane fade" id="stats" role="tabpanel">
                            <h4 class="mb-4">{{ __('Stats Items') }}</h4>
                            <div id="stats-items">
                                @foreach($settings['stats_items'] ?? [] as $index => $item)
                                    <div class="card mb-3 stat-item">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-md-2">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Icon') }}</label>
                                                        <div class="input-group">
                                                            <input type="text" name="stats_items[{{ $index }}][icon]" class="form-control icon-input"
                                                                   value="{{ old("stats_items.$index.icon", $item['icon'] ?? '') }}"
                                                                   placeholder="fa-filter" readonly>
                                                            <button type="button" class="btn btn-outline-secondary icon-picker-btn" data-target="stats_items[{{ $index }}][icon]">
                                                                <i class="fas {{ $item['icon'] ?? 'fa-icons' }}"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Title (Arabic)') }}</label>
                                                        <input type="text" name="stats_items[{{ $index }}][title][ar]" class="form-control"
                                                               value="{{ old("stats_items.$index.title.ar", $item['title']['ar'] ?? '') }}">
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="mb-3">
                                                        <label class="form-label">{{ __('Title (English)') }}</label>
                                                        <input type="text" name="stats_items[{{ $index }}][title][en]" class="form-control"
                                                               value="{{ old("stats_items.$index.title.en", $item['title']['en'] ?? '') }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Screens Tab -->
                        <div class="tab-pane fade" id="screens" role="tabpanel">
                            <h4 class="mb-4">{{ __('App Screens') }}</h4>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Section Title (Arabic)') }}</label>
                                        <input type="text" name="screens_section_title[ar]" class="form-control"
                                               value="{{ old('screens_section_title.ar', $settings['screens_section_title']['ar'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Section Title (English)') }}</label>
                                        <input type="text" name="screens_section_title[en]" class="form-control"
                                               value="{{ old('screens_section_title.en', $settings['screens_section_title']['en'] ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">{{ __('Current Screens') }}</label>
                                <div class="row g-3" id="current-screens">
                                    @foreach($screenImages as $screen)
                                    <div class="col-md-2">
                                        <div class="card">
                                            <img src="{{ asset('storage/'.$screen->image) }}" class="card-img-top" alt="Screen">
                                            <div class="card-body p-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="delete_screen_images[]" value="{{ $screen->id }}" id="delete_{{ $screen->id }}">
                                                    <label class="form-check-label small" for="delete_{{ $screen->id }}">
                                                        {{ __('Delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">{{ __('Add New Screens') }}</label>
                                <input type="file" name="screen_images[]" class="form-control @error('screen_images.*') is-invalid @enderror" accept="image/*" multiple>
                                <small class="text-muted">{{ __('You can select multiple images') }}</small>
                                @error('screen_images.*')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Colors Tab -->
                        <div class="tab-pane fade" id="colors" role="tabpanel">
                            <h4 class="mb-4">{{ __('Colors') }}</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Primary Color') }}</label>
                                        <input type="color" name="primary_color" class="form-control form-control-color w-100" style="height: 50px;"
                                               value="{{ old('primary_color', $settings['primary_color'] ?? '#6366f1') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Secondary Color') }}</label>
                                        <input type="color" name="secondary_color" class="form-control form-control-color w-100" style="height: 50px;"
                                               value="{{ old('secondary_color', $settings['secondary_color'] ?? '#8b5cf6') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Accent Color') }}</label>
                                        <input type="color" name="accent_color" class="form-control form-control-color w-100" style="height: 50px;"
                                               value="{{ old('accent_color', $settings['accent_color'] ?? '#ec4899') }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Text Color') }}</label>
                                        <input type="color" name="text_color" class="form-control form-control-color w-100" style="height: 50px;"
                                               value="{{ old('text_color', $settings['text_color'] ?? '#1f2937') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('Background Color') }}</label>
                                        <input type="color" name="background_color" class="form-control form-control-color w-100" style="height: 50px;"
                                               value="{{ old('background_color', $settings['background_color'] ?? '#ffffff') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> {{ __('Save Settings') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Select Icon') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control mb-3" id="iconSearch" placeholder="{{ __('Search icons...') }}">
                <div class="row g-2 icon-picker-modal" id="iconGrid"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Font Awesome icons list (popular ones)
const fontAwesomeIcons = [
    'fa-user', 'fa-user-plus', 'fa-users', 'fa-user-check', 'fa-user-shield',
    'fa-star', 'fa-heart', 'fa-thumbs-up', 'fa-check', 'fa-check-circle',
    'fa-times', 'fa-times-circle', 'fa-exclamation', 'fa-exclamation-circle',
    'fa-info', 'fa-info-circle', 'fa-question', 'fa-question-circle',
    'fa-bell', 'fa-envelope', 'fa-comment', 'fa-comments', 'fa-message',
    'fa-phone', 'fa-mobile', 'fa-headset', 'fa-microphone',
    'fa-home', 'fa-building', 'fa-store', 'fa-shop', 'fa-warehouse',
    'fa-cart-shopping', 'fa-bag-shopping', 'fa-basket-shopping',
    'fa-credit-card', 'fa-money-bill', 'fa-wallet', 'fa-coins',
    'fa-truck', 'fa-car', 'fa-plane', 'fa-ship', 'fa-bicycle',
    'fa-map', 'fa-map-marker', 'fa-location-dot', 'fa-compass',
    'fa-calendar', 'fa-clock', 'fa-hourglass', 'fa-stopwatch',
    'fa-search', 'fa-filter', 'fa-sliders', 'fa-gear', 'fa-cog',
    'fa-wrench', 'fa-screwdriver', 'fa-hammer', 'fa-tools',
    'fa-file', 'fa-file-text', 'fa-file-pdf', 'fa-file-image',
    'fa-folder', 'fa-folder-open', 'fa-box', 'fa-boxes',
    'fa-image', 'fa-images', 'fa-camera', 'fa-video',
    'fa-music', 'fa-film', 'fa-play', 'fa-pause', 'fa-stop',
    'fa-chart-line', 'fa-chart-bar', 'fa-chart-pie', 'fa-graph-up',
    'fa-trophy', 'fa-medal', 'fa-award', 'fa-certificate',
    'fa-gift', 'fa-tag', 'fa-tags', 'fa-bookmark',
    'fa-lock', 'fa-unlock', 'fa-key', 'fa-shield',
    'fa-eye', 'fa-eye-slash', 'fa-download', 'fa-upload',
    'fa-share', 'fa-link', 'fa-paperclip', 'fa-copy',
    'fa-print', 'fa-save', 'fa-trash', 'fa-edit',
    'fa-plus', 'fa-minus', 'fa-arrow-up', 'fa-arrow-down',
    'fa-arrow-left', 'fa-arrow-right', 'fa-circle', 'fa-square',
    'fa-lightbulb', 'fa-rocket', 'fa-fire', 'fa-bolt',
    'fa-crown', 'fa-gem', 'fa-palette', 'fa-brush',
];

let currentTarget = null;

// Initialize icon picker
document.addEventListener('DOMContentLoaded', function() {
    const iconGrid = document.getElementById('iconGrid');
    const iconSearch = document.getElementById('iconSearch');
    const modal = new bootstrap.Modal(document.getElementById('iconPickerModal'));

    // Populate icon grid
    function populateIcons(filter = '') {
        iconGrid.innerHTML = '';
        const filtered = fontAwesomeIcons.filter(icon => icon.includes(filter.toLowerCase()));

        filtered.forEach(icon => {
            const col = document.createElement('div');
            col.className = 'col-2';
            col.innerHTML = `
                <div class="icon-option" data-icon="${icon}">
                    <div class="icon-preview"><i class="fas ${icon}"></i></div>
                    <small>${icon.replace('fa-', '')}</small>
                </div>
            `;
            iconGrid.appendChild(col);
        });

        // Add click handlers
        document.querySelectorAll('.icon-option').forEach(option => {
            option.addEventListener('click', function() {
                const icon = this.dataset.icon;
                if (currentTarget) {
                    const input = document.querySelector(`input[name="${currentTarget}"]`);
                    const button = input.nextElementSibling;
                    input.value = icon;
                    button.querySelector('i').className = `fas ${icon}`;
                }
                modal.hide();
            });
        });
    }

    // Search functionality
    iconSearch.addEventListener('input', function() {
        populateIcons(this.value);
    });

    // Open icon picker
    document.querySelectorAll('.icon-picker-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentTarget = this.dataset.target;
            populateIcons();
            modal.show();
        });
    });

    // Initial population
    populateIcons();
});
</script>
@endpush
