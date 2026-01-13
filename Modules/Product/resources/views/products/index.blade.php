@extends('dashboard::layouts.master')

@section('title', __('Products - List'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('product.products.index') }}">{{ __('Products') }}</a></li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('product.products.create', ['product_type' => request('product_type', 'egg')]) }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
@php
    $currentType = request('product_type', 'egg');
@endphp

<!-- Removed Tabs since Sidebar handles navigation -->
<div class="mb-3">
    <h5 class="mb-0 text-capitalize">{{ __($currentType) }} {{ __('Products') }}</h5>
</div>

<x-dashboard::data-table
    route="{{ route('product.products.index', ['product_type' => $currentType]) }}"
    prefix="products"
    title="{{ __('Products List') }}"
    icon="bi-box-seam"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'is_active' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => [
                '' => __('All'),
                '1' => __('Active'),
                '0' => __('Inactive')
            ]
        ]
    ]"
>
    @include('product::products.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Trigger Image Upload
        $(document).off('click.triggerImageUpload').on('click.triggerImageUpload', '.trigger-image-upload', function() {
            $(this).siblings('input[type="file"]').click();
        });

        // Change button style on selection
        $(document).off('change.variantImageInput').on('change.variantImageInput', '.variant-image-input', function() {
            var btn = $(this).siblings('.trigger-image-upload');
            if (this.files.length > 0) {
                btn.removeClass('btn-outline-secondary').addClass('btn-outline-primary');
            } else {
                btn.removeClass('btn-outline-primary').addClass('btn-outline-secondary');
            }
        });

        // Toggle Variants
        // Use namespace to avoid duplicate bindings if script runs multiple times
        $(document).off('click.toggleVariants').on('click.toggleVariants', '.toggle-variants', function() {
            var btn = $(this);
            var row = btn.closest('tr');
            var url = btn.data('url');
            var icon = btn.find('i');
            
            // Use next() to get the immediate next element
            // We do not use next('tr') because if there is a text node or comment in between, 
            // some jQuery versions might behave differently or we might miss the immediate sibling if it's not a TR (though it should be).
            // But relying on next() is safer if we check the class immediately.
            var nextRow = row.next();
            
            // Check if the next row is our variant container
            if (nextRow.length && nextRow.hasClass('variant-row-container')) {
                nextRow.toggle();
                
                // Update icon based on visibility
                if (nextRow.is(':visible')) {
                    icon.removeClass('bi-chevron-down').addClass('bi-chevron-up');
                } else {
                    icon.removeClass('bi-chevron-up').addClass('bi-chevron-down');
                }
                return;
            }

            // If we are here, we need to load it
            // Loading state
            btn.prop('disabled', true);
            var originalClass = icon.attr('class');
            icon.attr('class', 'spinner-border spinner-border-sm');
            
            $.get(url, function(html) {
                // Remove any existing variant row if it exists but wasn't caught (safety)
                if (row.next().hasClass('variant-row-container')) {
                    row.next().remove();
                }

                var newRow = $('<tr class="variant-row-container"><td colspan="7" class="p-0"></td></tr>');
                newRow.find('td').html(html);
                row.after(newRow);
                
                // Set icon to UP (open)
                icon.attr('class', 'bi bi-chevron-up');
                btn.prop('disabled', false);
            }).fail(function() {
                // Use showToast if available, otherwise alert
                if (typeof showToast === 'function') {
                    showToast('error', 'Failed to load variants');
                } else {
                    alert('Failed to load variants');
                }
                // Revert icon
                icon.attr('class', 'bi bi-chevron-down');
                btn.prop('disabled', false);
            });
        });

        // Add Variant Form Submit
        $(document).off('submit.addVariantForm').on('submit.addVariantForm', '.add-variant-form', function(e) {
            e.preventDefault();
            var form = $(this);
            var container = form.closest('.variant-manager');
            var errorDiv = container.find('.error-message');
            var submitBtn = form.find('button[type="submit"]');
            
            submitBtn.prop('disabled', true);
            errorDiv.addClass('d-none');

            var formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    container.closest('td').html(response.html);
                    if (typeof showToast === 'function') {
                        showToast('success', response.message);
                    }
                },
                error: function(xhr) {
                    submitBtn.prop('disabled', false);
                    var msg = '';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(k, v) { msg += v[0] + '<br>'; });
                    } else {
                        msg = 'An error occurred';
                    }
                    errorDiv.html(msg).removeClass('d-none');
                }
            });
        });

        // Delete Variant
        (function(){
            var variantDeleteUrl = null;
            var variantDeleteContainer = null;
            $(document).off('click.deleteVariantBtn').on('click.deleteVariantBtn', '.delete-variant-btn', function() {
                var btn = $(this);
                variantDeleteUrl = btn.data('url');
                variantDeleteContainer = btn.closest('.variant-manager');
                var modalEl = document.getElementById('deleteOneModal');
                var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            });
            $(document).off('click.confirmVariantDelete').on('click.confirmVariantDelete', '#confirmDeleteOne', function() {
                if (!variantDeleteUrl) return;
                var modalEl = document.getElementById('deleteOneModal');
                var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                $.ajax({
                    url: variantDeleteUrl,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function(response) {
                        modal.hide();
                        if (variantDeleteContainer) {
                            variantDeleteContainer.closest('td').html(response.html);
                        }
                        if (typeof showToast === 'function') {
                            showToast('success', response.message);
                        }
                        variantDeleteUrl = null;
                        variantDeleteContainer = null;
                    },
                    error: function() {
                        modal.hide();
                        variantDeleteUrl = null;
                        variantDeleteContainer = null;
                    }
                });
            });
        })();

        // Update Variant (Single Row)
        $(document).off('click.updateVariantBtn').on('click.updateVariantBtn', '.update-variant-btn', function() {
            var btn = $(this);
            var url = btn.data('url');
            var row = btn.closest('.variant-row');
            var container = row.closest('.variant-manager');
            
            // Collect data from inputs in the row
            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'PUT'); // Laravel method spoofing for PUT
            
            row.find('input').each(function() {
                var input = $(this);
                if (input.attr('name')) {
                    if (input.attr('type') === 'file') {
                        if (input[0].files.length > 0) {
                            formData.append(input.attr('name'), input[0].files[0]);
                        }
                    } else if (input.attr('type') === 'checkbox') {
                         if (input.is(':checked')) {
                             formData.append(input.attr('name'), input.val());
                         }
                    } else {
                        formData.append(input.attr('name'), input.val());
                    }
                }
            });

            btn.prop('disabled', true);

            $.ajax({
                url: url,
                method: 'POST', // POST with _method: PUT
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // Refresh the list content
                    if (response.html) {
                        container.closest('td').html(response.html);
                    }
                    if (typeof showToast === 'function') {
                        showToast('success', response.message);
                    }
                    btn.prop('disabled', false);
                },
                error: function(xhr) {
                    btn.prop('disabled', false);
                    var msg = 'An error occurred';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    if (typeof showToast === 'function') {
                        showToast('error', msg);
                    } else {
                        alert(msg);
                    }
                }
            });
        });
    });
</script>
@endpush
