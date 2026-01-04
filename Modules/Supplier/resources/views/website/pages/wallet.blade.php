@extends('supplier::website.partials.master')
@section('title', __('Smart Egg / E-Wallet'))
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
      <!--  dashboard -->
      <div class="container">
      <div class="dashboard-section">
         @include('supplier::website.partials.sidebar')
         <div class="dashboard-content">
            <div class="dashboard-title-bar">
               <h2 class="dashboard-title"> {{ __('E-Wallet') }} </h2>
            </div>
            <div class="wallet-info-bar">
               <div class="wallet-info-text">
                  {{ __('Total Wallet Balance') }}
                  <span class="wallet-info-answer">
                  {{ number_format($balance, 2) }} {{ __('SAR') }}
                  </span>
               </div>
               <div class="wallet-actions" style="display: flex; gap: 10px;">
                   <button type="button" class="charge-link btn btn-primary" data-toggle="modal" data-target="#depositModal">
                   {{ __('Deposit Balance') }}
                   </button>
                   <button type="button" class="charge-link btn btn-outline-danger" data-toggle="modal" data-target="#withdrawModal">
                   {{ __('Withdraw Balance Request') }}
                   </button>
               </div>
            </div>
            <label class="order-label wallet-label">
            {{ __('Wallet Transactions History') }}
            </label>
            <!-- files Nav tabs -->
            <ul class="nav nav-tabs files-tabs" role="tablist">
               <li class="nav-item file-nav-item {{ !request('type') ? 'active' : '' }}">
                  <a class="nav-link file-nav-link" href="{{ route('supplier.website.wallet') }}"> {{ __('All') }} </a>
               </li>
               <li class="nav-item file-nav-item {{ request('type') == 'deposit' ? 'active' : '' }}">
                  <a class="nav-link file-nav-link" href="{{ route('supplier.website.wallet', ['type' => 'deposit']) }}">  {{ __('Deposits') }}  </a>
               </li>
               <li class="nav-item file-nav-item {{ request('type') == 'withdrawal' ? 'active' : '' }}">
                  <a class="nav-link file-nav-link" href="{{ route('supplier.website.wallet', ['type' => 'withdrawal']) }}">  {{ __('Withdrawals') }}  </a>
               </li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
               <div class="tab-pane active" id="using" role="tabpanel">
                  @include('supplier::website.pages.partials.wallet_transactions')
               </div>
            </div>
         </div>
      </div>
      </div>

      <!-- Deposit Modal -->
      <div class="modal fade" id="depositModal" tabindex="-1" role="dialog" aria-labelledby="depositModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="depositModalLabel">{{ __('Deposit to Wallet') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="depositForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="depositAmount">{{ __('Amount (SAR)') }}</label>
                            <input type="number" class="form-control" id="depositAmount" name="amount" min="1" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Pay') }}</button>
                    </div>
                </form>
            </div>
        </div>
      </div>

      <!-- Withdraw Modal -->
      <div class="modal fade" id="withdrawModal" tabindex="-1" role="dialog" aria-labelledby="withdrawModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="withdrawModalLabel">{{ __('Withdraw Request') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="withdrawForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="withdrawAmount">{{ __('Amount (SAR)') }}</label>
                            <input type="number" class="form-control" id="withdrawAmount" name="amount" min="1" step="0.01" required>
                            <small class="text-muted">{{ __('Available Balance:') }} {{ number_format($balance, 2) }} {{ __('SAR') }}</small>
                        </div>
                        @if(($withdrawTaxPercent ?? 0) > 0)
                        <div class="form-group border-top pt-2 mt-2" id="withdrawFeeSection" style="display:none;">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">{{ __('Requested Amount:') }}</span>
                                <span id="withdrawAmountDisplay">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-danger">{{ __('Withdrawal Fee') }} ({{ $withdrawTaxPercent }}%):</span>
                                <span id="withdrawFeeDisplay" class="text-danger">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between font-weight-bold border-top pt-1">
                                <span>{{ __('Total to deduct from wallet:') }}</span>
                                <span id="withdrawTotalDisplay">0.00</span>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('Cancel') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Confirm Request') }}</button>
                    </div>
                </form>
            </div>
        </div>
      </div>

      <!-- dashboard -->
  @include('supplier::website.partials.footer')
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
<script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
<script>
    $(document).ready(function() {
        // Filter Tabs (AJAX)
        $('.file-nav-link').on('click', function(e) {
            e.preventDefault();
            
            $('.file-nav-item').removeClass('active');
            $(this).parent().addClass('active');
            
            let url = $(this).attr('href');
            loadTransactions(url);
        });

        // Pagination (AJAX)
        $(document).on('click', '#using .pagination a', function(e) {
            e.preventDefault();
            let url = $(this).attr('href');
            loadTransactions(url);
        });

        function loadTransactions(url) {
            $('#using').css('opacity', '0.5');
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    $('#using').html(response).css('opacity', '1');
                },
                error: function() {
                    if(typeof Notyf !== 'undefined') {
                        new Notyf().error('حدث خطأ أثناء تحميل البيانات');
                    } else {
                        alert('حدث خطأ أثناء تحميل البيانات');
                    }
                    $('#using').css('opacity', '1');
                }
            });
        }

        // Deposit Form Submit
        $('#depositForm').on('submit', function(e) {
            e.preventDefault();
            
            let amountInput = $(this).find('input[name="amount"]');
            let amount = parseFloat(amountInput.val());
            
            if (!amount || amount <= 0) {
                if(typeof Notyf !== 'undefined') {
                    new Notyf().error('يرجى إدخال مبلغ صحيح');
                } else {
                    alert('يرجى إدخال مبلغ صحيح');
                }
                return;
            }

            let btn = $(this).find('button[type="submit"]');
            let originalText = btn.text();
            btn.prop('disabled', true).text('جاري المعالجة...');

            $.ajax({
                url: "{{ route('supplier.website.wallet.deposit') }}",
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status === 200 && response.data.redirect_url) {
                        window.location.href = response.data.redirect_url;
                    } else {
                        // Use Notyf if available, otherwise alert
                        if(typeof Notyf !== 'undefined') {
                            new Notyf().error(response.message || 'حدث خطأ ما');
                        } else {
                            alert(response.message || 'حدث خطأ ما');
                        }
                        btn.prop('disabled', false).text(originalText);
                    }
                },
                error: function(xhr) {
                    let msg = 'حدث خطأ ما';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    if(typeof Notyf !== 'undefined') {
                        new Notyf().error(msg);
                    } else {
                        alert(msg);
                    }
                    btn.prop('disabled', false).text(originalText);
                }
            });
        });

        // Withdraw Fee Calculation
        const withdrawTaxPercent = {{ $withdrawTaxPercent ?? 0 }};
        
        $('#withdrawAmount').on('input', function() {
            let amount = parseFloat($(this).val());
            let maxBalance = parseFloat("{{ $balance }}");
            
            if (isNaN(amount) || amount <= 0) {
                 $('#withdrawFeeSection').hide();
                 return;
            }

            if (withdrawTaxPercent > 0) {
                let fee = (amount * withdrawTaxPercent / 100);
                let total = amount + fee;
                
                $('#withdrawAmountDisplay').text(amount.toFixed(2));
                $('#withdrawFeeDisplay').text(fee.toFixed(2));
                $('#withdrawTotalDisplay').text(total.toFixed(2));
                $('#withdrawFeeSection').show();

                 if (total > maxBalance) {
                    $('#withdrawTotalDisplay').addClass('text-danger');
                } else {
                    $('#withdrawTotalDisplay').removeClass('text-danger');
                }
            }
        });

        // Withdraw Form Submit
        $('#withdrawForm').on('submit', function(e) {
            e.preventDefault();
            
            // Client-side validation
            let amountInput = $('#withdrawAmount');
            let amount = parseFloat(amountInput.val());
            let maxBalance = parseFloat("{{ $balance }}"); // Ensure we get the raw value
            
            if (!amount || amount <= 0) {
                if(typeof Notyf !== 'undefined') {
                    new Notyf().error('يرجى إدخال مبلغ صحيح');
                } else {
                    alert('يرجى إدخال مبلغ صحيح');
                }
                return;
            }

            // Calculate total with fee
            let fee = 0;
            if (withdrawTaxPercent > 0) {
                fee = (amount * withdrawTaxPercent / 100);
            }
            let total = amount + fee;

            if (total > maxBalance) {
                if(typeof Notyf !== 'undefined') {
                    new Notyf().error('المبلغ المطلوب (مع الرسوم) أكبر من الرصيد المتاح');
                } else {
                    alert('المبلغ المطلوب (مع الرسوم) أكبر من الرصيد المتاح');
                }
                return;
            }

            let btn = $(this).find('button[type="submit"]');
            let originalText = btn.text();
            btn.prop('disabled', true).text('جاري المعالجة...');

            $.ajax({
                url: "{{ route('supplier.website.wallet.withdraw') }}",
                method: 'POST',
                data: $(this).serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status === 200) {
                        if(typeof Notyf !== 'undefined') {
                            new Notyf().success(response.message);
                        } else {
                            alert(response.message);
                        }
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                    } else {
                        if(typeof Notyf !== 'undefined') {
                            new Notyf().error(response.message);
                        } else {
                            alert(response.message);
                        }
                        btn.prop('disabled', false).text(originalText);
                    }
                },
                error: function(xhr) {
                    let msg = 'حدث خطأ ما';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    if(typeof Notyf !== 'undefined') {
                        new Notyf().error(msg);
                    } else {
                        alert(msg);
                    }
                    btn.prop('disabled', false).text(originalText);
                }
            });
        });
    });
</script>
@endpush
