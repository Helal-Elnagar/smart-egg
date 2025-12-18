@extends('supplier::website.partials.master')
@section('title', __('Products'))

@section('header')
  @include('supplier::website.partials.top-header')
@endsection

@section('content')
  <div class="container">
    <div class="dashboard-section">
      @include('supplier::website.partials.sidebar')
      <div class="dashboard-content">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">{{ __('Manage Products') }}</h3>
        </div>

        <!-- Products List -->
        <div class="dashboard-table-div">
            <table class="dashboard-table">
                <tbody>
                    <tr class="table-head">
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Created At') }}</th>
                        <th class="text-center">{{ __('Action') }}</th>
                    </tr>
                    @forelse($products as $product)
                        <tr class="table-record">
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($product->image)
                                        <img src="{{ $product->image_url }}" alt="" class="rounded me-3" width="40" height="40">
                                    @else
                                        <div class="rounded me-3 bg-light d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="las la-box text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <h6 class="mb-0 text-dark">{{ $product->name }}</h6>
                                        <small class="text-muted">#{{ $product->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-soft-primary text-primary">{{ __($product->product_type) }}</span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $product->created_at->format('Y-m-d') }}</span>
                            </td>
                            <td class="table-btn text-center">
                                <button class="btn btn-sm btn-light border toggle-variants" 
                                        data-url="{{ route('supplier.products.variants', $product->id) }}"
                                        type="button"
                                        title="{{ __('Show Pricing') }}">
                                    <i class="las la-chevron-down"></i>
                                </button>
                            </td>
                        </tr>
                        <!-- Variants Container (Hidden by default) -->
                        <tr class="variant-row-container" style="display: none;">
                            <td colspan="4" class="p-0 border-0"></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-5 text-muted">
                                <i class="las la-box-open fs-1 mb-3"></i>
                                <p>{{ __('No products found for this category.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($products->hasPages())
                <div class="card-footer bg-white border-top-0 py-3">
                    {{ $products->appends(['product_type' => $productType])->links() }}
                </div>
            @endif
        </div>

      </div>
    </div>
  </div>
  @include('supplier::website.partials.footer')
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('dashboard-assets/css/select2.min.css') }}">
<style>
    .select2-container--default .select2-selection--single {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        height: 31px; /* Match form-select-sm */
        padding: 2px 24px 2px 8px; /* Adjust for RTL/LTR if needed */
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 29px;
    }
    /* RTL Support for Select2 */
    [dir="rtl"] .select2-container--default .select2-selection--single .select2-selection__arrow {
        left: 1px;
        right: auto;
    }
    [dir="rtl"] .select2-container--default .select2-selection--single {
        padding: 2px 8px 2px 24px;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('dashboard-assets/js/select2.full.min.js') }}"></script>
<script>
    function initVariantPlugins(container) {
        container.find('.variant-select2').select2({
            width: '100%',
            dropdownParent: container, // Important for nested handling if any
            dir: $('html').attr('dir') || 'rtl'
        });
    }

    $(document).ready(function() {
        // Toggle Variants
        $(document).on('click', '.toggle-variants', function() {
            var btn = $(this);
            var row = btn.closest('tr');
            var url = btn.data('url');
            var icon = btn.find('i');
            var nextRow = row.next('.variant-row-container');
            var contentTd = nextRow.find('td');

            if (contentTd.children().length > 0) {
                // Content already loaded, just toggle
                nextRow.toggle();
                if (nextRow.is(':visible')) {
                    icon.removeClass('la-chevron-down').addClass('la-chevron-up');
                    btn.addClass('active');
                } else {
                    icon.removeClass('la-chevron-up').addClass('la-chevron-down');
                    btn.removeClass('active');
                }
                return;
            }

            // Load content
            btn.prop('disabled', true);
            var originalIconClass = icon.attr('class');
            icon.attr('class', 'las la-spinner la-spin');

            $.get(url, function(html) {
                contentTd.html(html);
                nextRow.show();
                initVariantPlugins(contentTd);
                icon.attr('class', 'las la-chevron-up');
                btn.prop('disabled', false).addClass('active');
            }).fail(function() {
                alert('{{ __("Failed to load variants") }}');
                icon.attr('class', originalIconClass);
                btn.prop('disabled', false);
            });
        });

        // Add Variant AJAX
        $(document).on('submit', '.add-variant-form', function(e) {
            e.preventDefault();
            var form = $(this);
            // The form is inside the .variant-manager div, which is inside the td
            var contentTd = form.closest('td'); 
            var btn = form.find('button[type="submit"]');
            var originalText = btn.html();

            btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i>');
            form.find('.error-message').addClass('d-none').text('');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.html) {
                        contentTd.html(response.html);
                        initVariantPlugins(contentTd);
                    }
                },
                error: function(xhr) {
                    btn.html(originalText).prop('disabled', false);
                    var errors = xhr.responseJSON?.errors;
                    var msg = xhr.responseJSON?.message || '{{ __("Error adding variant") }}';
                    
                    if (errors) {
                        msg = Object.values(errors)[0][0];
                    }
                    
                    var alertBox = form.find('.error-message');
                    if(alertBox.length > 0) {
                        alertBox.removeClass('d-none').text(msg);
                    } else {
                        alert(msg);
                    }
                }
            });
        });

        // Update Variant AJAX
        $(document).on('submit', '.update-price-form', function(e) {
            e.preventDefault();
            var form = $(this);
            var contentTd = form.closest('.variant-manager').parent();
            var btn = form.find('button[type="submit"]');
            var originalText = btn.html();

            btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i>');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.html) {
                        contentTd.html(response.html);
                        initVariantPlugins(contentTd);
                    }
                },
                error: function(xhr) {
                    btn.html(originalText).prop('disabled', false);
                    var msg = xhr.responseJSON?.message || '{{ __("Error updating variant") }}';
                    alert(msg);
                }
            });
        });

        // Delete Variant AJAX
        $(document).on('submit', '.delete-variant-form', function(e) {
            e.preventDefault();
            if (!confirm('{{ __("Are you sure you want to delete this variant?") }}')) return;

            var form = $(this);
            var contentTd = form.closest('.variant-manager').parent();
            var btn = form.find('button[type="submit"]');

            btn.prop('disabled', true).html('<i class="las la-spinner la-spin"></i>');

            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                success: function(response) {
                    if (response.html) {
                        contentTd.html(response.html);
                        initVariantPlugins(contentTd);
                    }
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="las la-trash"></i>');
                    var msg = xhr.responseJSON?.message || '{{ __("Error deleting variant") }}';
                    alert(msg);
                }
            });
        });
    });
</script>
@endpush
