<div class="p-3 variant-manager" id="variants-container-{{ $product->id }}" style="background-color: #f9f9f9;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0 fw-bold">{{ __('Manage Prices') }} - {{ $product->name }} <span class="badge bg-info">{{ __($product->product_type) }}</span></h6>
    </div>
    
    <!-- Add Form -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body p-3">
            <form class="add-variant-form row g-2 align-items-center" action="{{ route('supplier.products.store', $product->id) }}">
                @csrf
                <!-- Variant Select (Catalog) -->
                <div class="col-md-3">
                    <select name="variant_id" class="form-select form-select-sm variant-select2" required>
                        <option value="">{{ __('Select Variant') }}</option>
                        @foreach($availableVariants as $av)
                            <option value="{{ $av->variant_id }}" 
                                data-units="{{ $av->units_per_package }}" 
                                data-items="{{ $av->items_per_unit }}"
                                data-weight="{{ $av->weight }}"
                            >{{ __($av->variant->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Dynamic Inputs based on Type -->
                @if($product->product_type == 'egg')
                    <div class="col-md-2">
                        <input type="number" name="units_per_package" placeholder="{{ __('Trays/Carton') }}" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="items_per_unit" placeholder="{{ __('Eggs/Tray') }}" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="price" placeholder="{{ __('Price/Carton') }}" class="form-control form-control-sm" required>
                    </div>
                @elseif($product->product_type == 'meat')
                    <div class="col-md-2">
                        <input type="number" step="0.001" name="weight" placeholder="{{ __('Weight (Kg)') }}" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="units_per_package" placeholder="{{ __('Trays/Bags') }}" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="price" placeholder="{{ __('Price') }}" class="form-control form-control-sm" required>
                    </div>
                @elseif($product->product_type == 'organics')
                    <div class="col-md-2">
                        <input type="number" step="0.001" name="weight" placeholder="{{ __('Weight (Kg)') }}" class="form-control form-control-sm bg-light" readonly>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="price" placeholder="{{ __('Price') }}" class="form-control form-control-sm" required>
                    </div>
                @endif
                
                <div class="col-auto">
                     <button type="submit" class="btn btn-sm btn-primary">
                        <i class="las la-plus"></i> {{ __('Add') }}
                     </button>
                </div>
            </form>
        </div>
    </div>

    <div class="alert alert-danger d-none error-message"></div>

    <!-- List Table -->
    <div class="dashboard-table-div">
        <table class="dashboard-table">
            <tbody>
                <tr class="table-head">
                    <th style="min-width: 150px;">{{ __('Variant') }}</th> <!-- Size / Type -->
                    @if($product->product_type == 'egg')
                        <th style="min-width: 100px;">{{ __('Trays/Carton') }}</th>
                        <th style="min-width: 100px;">{{ __('Eggs/Tray') }}</th>
                        <th style="min-width: 80px;">{{ __('Total Eggs') }}</th>
                        <th style="min-width: 100px;">{{ __('Price/Carton') }}</th>
                    @elseif($product->product_type == 'meat')
                        <th style="min-width: 100px;">{{ __('Weight (Kg)') }}</th>
                        <th style="min-width: 100px;">{{ __('Trays/Bags') }}</th>
                        <th style="min-width: 100px;">{{ __('Price') }}</th>
                        <th style="min-width: 80px;">{{ __('Total Price') }}</th>
                    @elseif($product->product_type == 'organics')
                        <th style="min-width: 100px;">{{ __('Weight (Kg)') }}</th>
                        <th style="min-width: 100px;">{{ __('Price') }}</th>
                        <th style="min-width: 80px;">{{ __('Total Price') }}</th>
                    @endif
                    <th>{{ __('Availability') }}</th>
                    <th class="text-center">{{ __('Actions') }}</th>
                </tr>
                @forelse($variants as $v)
                <tr class="table-record" data-id="{{ $v->id }}">
                    <td class="align-middle">{{ __($v->variant->name) }}</td>
                    
                    @if($product->product_type == 'egg')
                        <td><input type="number" class="form-control form-control-sm bg-light" value="{{ $v->units_per_package }}" disabled></td>
                        <td><input type="number" class="form-control form-control-sm bg-light" value="{{ $v->items_per_unit }}" disabled></td>
                        <td class="align-middle">{{ $v->units_per_package * $v->items_per_unit }}</td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm" name="price" value="{{ $v->price }}" form="update-form-{{ $v->id }}" required>
                        </td>
                    @elseif($product->product_type == 'meat')
                        <td><input type="number" step="0.001" class="form-control form-control-sm bg-light" value="{{ $v->weight }}" disabled></td>
                        <td><input type="number" class="form-control form-control-sm bg-light" value="{{ $v->units_per_package }}" disabled></td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm" name="price" value="{{ $v->price }}" form="update-form-{{ $v->id }}" required>
                        </td>
                        <td class="align-middle">{{ number_format($v->total_price, 2) }}</td>
                    @elseif($product->product_type == 'organics')
                        <td><input type="number" step="0.001" class="form-control form-control-sm bg-light" value="{{ $v->weight }}" disabled></td>
                        <td>
                            <input type="number" step="0.01" class="form-control form-control-sm" name="price" value="{{ $v->price }}" form="update-form-{{ $v->id }}" required>
                        </td>
                        <td class="align-middle">{{ number_format($v->total_price, 2) }}</td>
                    @endif
                    
                    <td class="align-middle text-center">
                         <span class="badge bg-success">{{ __('Active') }}</span>
                    </td>
                    <td class="table-btn text-center align-middle">
                        <form action="{{ route('supplier.products.update', $v->id) }}" method="POST" id="update-form-{{ $v->id }}" class="d-inline update-price-form">
                            @csrf
                            <button type="submit">
                                <i class="las la-check text-success"></i>
                            </button>
                        </form>
                        
                        <form action="{{ route('supplier.products.destroy', $v->id) }}" method="POST" class="d-inline delete-variant-form">
                            @csrf
                            <button type="submit" class="delete-product">
                                <i class="las la-trash text-danger"></i>
                            </button>
                        </form>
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

<script>
    // Handle variant selection to populate read-only fields
    $(document).off('change', '.variant-select2').on('change', '.variant-select2', function() {
        var selectedOption = $(this).find('option:selected');
        var form = $(this).closest('form');
        
        var units = selectedOption.data('units');
        var items = selectedOption.data('items');
        var weight = selectedOption.data('weight');
        
        if (units !== undefined && units !== null) form.find('input[name="units_per_package"]').val(units);
        if (items !== undefined && items !== null) form.find('input[name="items_per_unit"]').val(items);
        if (weight !== undefined && weight !== null) form.find('input[name="weight"]').val(weight);
    });
</script>
