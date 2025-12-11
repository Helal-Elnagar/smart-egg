@extends('dashboard::layouts.master')

@section('title', __('سوق الأسعار'))

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.market.prices') }}">{{ __('سوق الأسعار') }}</a></li>
    <li class="breadcrumb-item active">{{ __('الجدول') }}</li>
@endsection

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex gap-2 mb-3 justify-content-end">
            <button class="btn btn-outline-secondary type-btn" data-type="organics">{{ __('الأعلاف') }}</button>
            <button class="btn btn-outline-secondary type-btn" data-type="meat">{{ __('لحوم الدواجن') }}</button>
            <button class="btn btn-warning type-btn" data-type="egg">{{ __('بيض الدواجن') }}</button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle mb-0" id="market-table">
                <thead class="bg-dark text-white">
                    <tr id="market-columns">
                        <th class="text-center" style="min-width:160px">{{ __('الشركات') }}</th>
                    </tr>
                </thead>
                <tbody id="market-rows"></tbody>
            </table>
        </div>
    </div>
</div>

<template id="row-template">
    <tr></tr>
</template>

<template id="cell-template">
    <td class="text-center"></td>
</template>

@push('scripts')
<script>
    const columnsEl = document.getElementById('market-columns');
    const rowsEl = document.getElementById('market-rows');
    const btns = document.querySelectorAll('.type-btn');
    let currentType = 'egg';

    function api(url, params = {}) {
        const q = new URLSearchParams(params).toString();
        return fetch(url + (q ? ('?' + q) : ''))
            .then(r => r.json());
    }

    function upDownIcon(dir) {
        if (dir === 'up') return '<span class="text-danger">&#8593;</span>';
        if (dir === 'down') return '<span class="text-success">&#8595;</span>';
        return '';
    }

    function renderTable(data) {
        columnsEl.innerHTML = '<th class="text-center" style="min-width:160px">{{ __('الشركات') }}</th>';
        data.columns.forEach(c => {
            const th = document.createElement('th');
            th.className = 'text-center';
            th.textContent = c.label?.ar ?? c.label;
            columnsEl.appendChild(th);
        });

        rowsEl.innerHTML = '';
        data.rows.forEach(row => {
            const tr = document.getElementById('row-template').content.firstElementChild.cloneNode(true);
            const company = document.createElement('td');
            company.textContent = row.product_name?.ar ?? row.product_name;
            company.className = 'text-end';
            tr.appendChild(company);

            row.cells.forEach(cell => {
                const td = document.getElementById('cell-template').content.firstElementChild.cloneNode(true);
                const price = cell.price == null ? '-' : Number(cell.price).toFixed(0);
                const arrow = upDownIcon(cell.direction);
                td.innerHTML = price + ' ' + arrow;
                tr.appendChild(td);
            });

            rowsEl.appendChild(tr);
        });
    }

    function load(type) {
        const url = '{{ route('api.product.stock-market.prices') }}';
        api(url, type ? { product_type: type } : {}).then(res => {
            if (res?.status !== true && res?.data == null) return;
            renderTable(res.data);
        });
    }

    btns.forEach(b => {
        b.addEventListener('click', () => {
            currentType = b.dataset.type;
            btns.forEach(x => x.classList.remove('btn-warning'));
            b.classList.add('btn-warning');
            load(currentType);
        });
    });

    load(currentType);
</script>
@endpush
@endsection
