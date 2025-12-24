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
              @foreach($auction->items as $item)
              <div class="proposal-block">
                <div class="product-details">
                  <div class="product-img">
                    <img class="img-responsive" src="{{ $item->product->image_url ?? asset('images/01.png') }}" alt="product image">
                  </div>
                  <div class="product-text">
                    <h3 class="product-title">{{ $item->product->name }} @if($item->variant) - {{ $item->variant->name }} @endif</h3>
                    <ul class="product-details-list">
                      <li>
                        <i class="las la-border-all product-details-list-icon"></i> {{ __($item->product->product_type) }}
                      </li>
                      @if($item->variant)
                      <li>
                        <i class="las la-weight-hanging product-details-list-icon"></i> {{ $item->variant->name }}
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
                      <input type="number" step="0.01" min="0" name="prices[{{ $item->id }}]" class="form-input-1" placeholder="">
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
              <div class="proposal-block">
                <div class="proposal-inputs">
                  <div class="form-block">
                    <label class="form-label">ملاحظات</label>
                    <div class="form-input-div">
                      <textarea name="notes" class="form-input-1" rows="3" placeholder=""></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="submit-btn-div">
              <button type="submit" class="submit-btn">إرسال</button>
            </div>
          </form>
        </div>
      </div>
    </div>
