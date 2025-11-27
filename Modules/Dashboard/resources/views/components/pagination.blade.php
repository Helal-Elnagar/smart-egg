@props(['items'])

@php
    $current = $items->currentPage();
    $last = $items->lastPage();
    $total = $items->total();
    $from = $items->firstItem() ?? 0;
    $to = $items->lastItem() ?? 0;
@endphp

<div class="card-footer d-flex align-items-center justify-content-between mt-3">
    <div class="text-muted small">
        @lang('Showing') {{ $from }}–{{ $to }} @lang('Of') {{ $total }}
    </div>
    
    <ul class="pagination pagination-sm mb-0">
        {{-- Previous Button --}}
        <li class="page-item {{ $current <= 1 ? 'disabled' : '' }}">
            <a class="page-link" data-page="{{ $current - 1 }}" href="#">@lang('Previous')</a>
        </li>
        
        {{-- Current Page Number --}}
        <li class="page-item active">
            <a class="page-link" href="#">{{ $current }}</a>
        </li>
        
        {{-- Next Button --}}
        <li class="page-item {{ $current >= $last ? 'disabled' : '' }}">
            <a class="page-link" data-page="{{ $current + 1 }}" href="#">@lang('Next')</a>
        </li>
    </ul>
</div>

