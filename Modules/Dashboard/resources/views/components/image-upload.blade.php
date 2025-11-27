@props([
    'name' => 'image',
    'label' => 'Image',
    'required' => false,
    'currentImage' => null,
    'placeholder' => 'Click to upload image',
    'accept' => 'image/*',
])

<div class="image-upload-wrapper">
    <label class="form-label">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>

    <div class="image-upload-container" onclick="document.getElementById('{{ $name }}_input').click()">
        <div class="image-preview" id="{{ $name }}_preview">
            @if($currentImage)
                <img src="{{ $currentImage }}" alt="Current image" class="preview-img">
                <div class="image-overlay">
                    <i class="bi bi-camera fs-1"></i>
                    <p class="mb-0">{{ __('Click to change image') }}</p>
                </div>
            @else
                <div class="image-placeholder">
                    <i class="bi bi-cloud-upload fs-1"></i>
                    <p class="mb-0 mt-2">{{ $placeholder }}</p>
                </div>
            @endif
        </div>
    </div>

    <input
        type="file"
        id="{{ $name }}_input"
        name="{{ $name }}"
        class="d-none @error($name) is-invalid @enderror"
        accept="{{ $accept }}"
        onchange="previewImage(this, '{{ $name }}_preview')"
        aria-required="{{ $required ? 'true' : 'false' }}"
        {{ $attributes }}
    >

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<style>
.image-upload-wrapper {
    margin-bottom: 1rem;
}

.image-upload-container {
    cursor: pointer;
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.image-upload-container:hover {
    border-color: #0d6efd;
    background: #e7f1ff;
}

.image-preview {
    position: relative;
    width: 100%;
    height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-placeholder {
    text-align: center;
    color: #6c757d;
}

.preview-img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.image-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: white;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.image-upload-container:hover .image-overlay {
    opacity: 1;
}

@error($name)
.image-upload-container {
    border-color: #dc3545;
}
@enderror
</style>

<script>
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="preview-img">
                <div class="image-overlay">
                    <i class="bi bi-camera fs-1"></i>
                    <p class="mb-0">{{ __('Click to change image') }}</p>
                </div>
            `;
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>

