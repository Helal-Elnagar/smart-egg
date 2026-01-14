   <div class="modal fade" id="sendProposalModal" tabindex="-1" aria-labelledby="sendProposalModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="sendProposalModalLabel">إرسال عرض سعر</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form action="{{ route('supplier.website.auctions.offer', $auction->id) }}" method="POST">
            @csrf
            <div class="modal-body">
              @if ($errors->any())
                  <div class="alert alert-danger">
                      <ul>
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif

              @foreach($auction->items as $item)
              @php
                  $variantImage = null;
                  if ($item->variant) {
                      $baseVariant = \Modules\Product\Models\ProductVariant::query()
                          ->where('product_id', $item->product_id)
                          ->where('variant_id', $item->variant_id)
                          ->whereNull('supplier_id')
                          ->orderByDesc('id')
                          ->first();
                      $variantImage = $baseVariant?->image;
                  }
              @endphp
              <div class="proposal-block">
                <div class="product-details">
                  <div class="product-img">
                    <img class="img-responsive" src="{{ $variantImage ?? $item->product->image_url ?? asset('images/01.png') }}" alt="product image">
                  </div>
                  <div class="product-text">
                    <h3 class="product-title">{{ $item->product->name }} @if($item->variant) - {{ __($item->variant->name) }} @endif</h3>
                    <ul class="product-details-list">
                      <li>
                        <i class="las la-border-all product-details-list-icon"></i> {{ __($item->product->product_type) }}
                      </li>
                      @if($item->variant)
                      <li>
                        <i class="las la-weight-hanging product-details-list-icon"></i> {{ __($item->variant->name) }}
                      </li>
                      @endif
                    </ul>
                    <ul class="product-details-list">
                      <li class="product-details-list-label">الكمية المطلوبة</li>
                      <li>{{ $item->quantity }}</li>
                    </ul>
                  </div>
                </div>
                <div class="proposal-inputs">
                  <div class="form-block">
                    <label class="form-label">السعر</label>
                    <div class="form-input-div">
                      <span class="arrow-icon">ر.س</span>
                      <input type="number" step="0.01" min="0" name="prices[{{ $item->id }}]" class="form-input-1 @error('prices.'.$item->id) is-invalid @enderror" placeholder="" value="{{ old('prices.'.$item->id) }}">
                      @error('prices.'.$item->id)
                          <span class="invalid-feedback" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    </div>
                  </div>
                </div>
              </div>
              @endforeach

              <div class="form-group mt-3">
                  <label>شركة الشحن <span class="text-danger">*</span></label>
                  <select name="shipping_company_id" class="form-control @error('shipping_company_id') is-invalid @enderror" required
                          oninvalid="this.setCustomValidity('يرجى اختيار شركة الشحن')"
                          oninput="this.setCustomValidity('')">
                      <option value="">اختر شركة شحن</option>
                      @foreach($shippingCompanies as $company)
                          <option value="{{ $company->id }}" {{ old('shipping_company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }} ({{ $company->fees }} SAR)</option>
                      @endforeach
                  </select>
                  @error('shipping_company_id')
                      <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                      </span>
                  @enderror
              </div>

              <div class="form-group mt-3">
                  <label>شركة التأمين <span class="text-danger">*</span></label>
                  <select name="insurance_company_id" class="form-control @error('insurance_company_id') is-invalid @enderror" required>
                      <option value="">اختر شركة تأمين</option>
                      @foreach($insuranceCompanies as $company)
                          <option value="{{ $company->id }}" {{ old('insurance_company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                      @endforeach
                  </select>
                  @error('insurance_company_id')
                      <span class="invalid-feedback" role="alert">
                          <strong>{{ $message }}</strong>
                      </span>
                  @enderror
              </div>

              <div class="form-group">
                <label>ملاحظات</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
              </div>

              <button type="submit" class="submit-btn">إرسال</button>
            </div>
            <div class="submit-btn-div">
            </div>
          </form>
        </div>
      </div>
    </div>

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#sendProposalModal').modal('show');
    });
</script>
@endif
@if($errors->has('prices'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
           // Assuming notyf is available globally as per user request
           if(typeof noty === 'function') {
               noty({
                   type: 'error',
                   text: '{{ $errors->first("prices") }}',
                   timeout: 5000
               });
           } else if (typeof notyf !== 'undefined') {
                notyf.error('{{ $errors->first("prices") }}');
           }
        });
    </script>
@endif
