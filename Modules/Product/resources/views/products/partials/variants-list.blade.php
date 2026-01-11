<div class="p-3 bg-light border-bottom variant-manager" id="variants-container-{{ $product->id }}">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="mb-0 text-primary">{{ __('Manage Variants') }} - {{ $product->name }} <span class="badge bg-info">{{ __($product->product_type) }}</span></h6>
    </div>
    
    <!-- Add Form -->
    <form class="add-variant-form row g-2 mb-3 align-items-end" action="{{ route('product.products.variants.store', $product->id) }}">
        @csrf
        <!-- Variant Select (Catalog) -->
        <div class="col-md-3">
            <label class="small text-muted">{{ __('Variant Type') }}</label>
            <select name="variant_id" class="form-select form-select-sm" required>
                <option value="">{{ __('Select Variant') }}</option>
                @foreach($availableVariants as $av)
                    <option value="{{ $av->id }}">{{ __($av->name) }}</option>
                @endforeach
            </select>
        </div>

        <!-- Dynamic Inputs based on Type -->
        @if($product->product_type == 'egg')
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Trays/Carton') }}</label>
                <input type="number" name="units_per_package" placeholder="{{ __('Count') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Eggs/Tray') }}</label>
                <input type="number" name="items_per_unit" placeholder="{{ __('Count') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Price/Carton') }}</label>
                <input type="number" step="0.01" name="price" placeholder="{{ __('Price') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Image') }}</label>
                <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
            </div>
        @elseif($product->product_type == 'meat')
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Weight (Kg)') }}</label>
                <input type="number" step="0.001" name="weight" placeholder="{{ __('Weight') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Trays/Bags') }}</label>
                <input type="number" name="units_per_package" placeholder="{{ __('Count') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Price/Kg') }}</label>
                <input type="number" step="0.01" name="price" placeholder="{{ __('Price') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Image') }}</label>
                <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
            </div>
        @elseif($product->product_type == 'organics')
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Weight (Kg)') }}</label>
                <input type="number" step="0.001" name="weight" placeholder="{{ __('Weight') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Price/Kg') }}</label>
                <input type="number" step="0.01" name="price" placeholder="{{ __('Price') }}" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="small text-muted">{{ __('Image') }}</label>
                <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
            </div>
        @endif
        
        <div class="col-auto">
             <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-lg"></i> {{ __('Add') }}
             </button>
        </div>
    </form>

    <div class="alert alert-danger d-none error-message"></div>

    <!-- List Table -->
    <div class="table-responsive">
        <table class="table table-sm table-bordered table-hover bg-white">
            <thead class="table-light">
                <tr>
                    <th>{{ __('Variant') }}</th> <!-- Size / Type -->
                    @if($product->product_type == 'egg')
                        <th>{{ __('Trays/Carton') }}</th>
                        <th>{{ __('Eggs/Tray') }}</th>
                        <th>{{ __('Total Eggs') }}</th>
                        <th>{{ __('Price/Carton') }}</th>
                    @elseif($product->product_type == 'meat')
                        <th>{{ __('Weight (Kg)') }}</th>
                        <th>{{ __('Trays/Bags') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Total Price') }}</th>
                    @elseif($product->product_type == 'organics')
                        <th>{{ __('Weight (Kg)') }}</th>
                        <th>{{ __('Price') }}</th>
                        <th>{{ __('Total Price') }}</th>
                    @endif
                    <th class="text-center">{{ __('Image') }}</th>
                    <th>{{ __('Availability') }}</th>
                    <th class="text-center">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($variants as $v)
                <tr class="variant-row" data-id="{{ $v->id }}">
                    <td class="align-middle">{{ __($v->variant->name) }}</td>
                    @if($product->product_type == 'egg')
                        <td><input type="number" class="form-control form-control-sm" name="units_per_package" value="{{ $v->units_per_package }}" required></td>
                        <td><input type="number" class="form-control form-control-sm" name="items_per_unit" value="{{ $v->items_per_unit }}" required></td>
                        <td class="align-middle">{{ $v->units_per_package * $v->items_per_unit }}</td>
                        <td><input type="number" step="0.01" class="form-control form-control-sm" name="price" value="{{ $v->price }}" disabled></td>
                    @elseif($product->product_type == 'meat')
                        <td><input type="number" step="0.001" class="form-control form-control-sm" name="weight" value="{{ $v->weight }}" required></td>
                        <td><input type="number" class="form-control form-control-sm" name="units_per_package" value="{{ $v->units_per_package }}" required></td>
                        <td><input type="number" step="0.01" class="form-control form-control-sm" name="price" value="{{ $v->price }}" disabled></td>
                        <td class="align-middle">{{ number_format($v->total_price, 2) }}</td>
                    @elseif($product->product_type == 'organics')
                        <td><input type="number" step="0.001" class="form-control form-control-sm" name="weight" value="{{ $v->weight }}" required></td>
                        <td><input type="number" step="0.01" class="form-control form-control-sm" name="price" value="{{ $v->price }}" disabled></td>
                        <td class="align-middle">{{ number_format($v->total_price, 2) }}</td>
                    @endif
                    <td class="align-middle text-center">
                        <div class="image-upload-wrapper">
                            <input type="file" name="image" class="d-none variant-image-input" accept="image/*">
                            <button type="button" class="btn btn-sm btn-outline-secondary trigger-image-upload" title="{{ __('Upload Image') }}">
                                <i class="bi bi-image"></i>
                            </button>
                            @if($v->hasMedia('image'))
                                <a href="{{ $v->getFirstMediaUrl('image') }}" target="_blank">
                                    <img src="{{ $v->getFirstMediaUrl('image') }}" class="mt-1 rounded" style="width: 24px; height: 24px;">
                                </a>
                            @endif
                        </div>
                    </td>
                    <td class="align-middle text-center">
                        {!! toggleBooleanView($v, route('dashboard.model.toggle', ['model' => 'ProductVariant', 'id' => $v->id, 'field' => 'is_active', 'module' => 'Product']), 'is_active') !!}
                    </td>
                    <td class="text-center align-middle">
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-success update-variant-btn" data-url="{{ route('product.variants.update', $v->id) }}">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button class="btn btn-outline-danger delete-variant-btn" data-url="{{ route('product.variants.destroy', $v->id) }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center text-muted">{{ __('No variants added yet.') }}</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
