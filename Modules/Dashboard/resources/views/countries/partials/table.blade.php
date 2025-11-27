@php
  $headers = [
    ['label' => '', 'key' => 'select', 'sortable' => false],
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => 'الاسم', 'key' => 'name', 'sortable' => false],
    ['label' => 'المفتاح', 'key' => 'key', 'sortable' => false],
    ['label' => 'العملة', 'key' => 'currency', 'sortable' => false],
    ['label' => 'رمز العملة', 'key' => 'currency_code', 'sortable' => false],
    ['label' => 'Iso2', 'key' => 'iso2', 'sortable' => false],
    ['label' => 'Iso3', 'key' => 'iso3', 'sortable' => false],
    ['label' => 'العلم', 'key' => 'flag', 'sortable' => false],
    ['label' => 'الإجراءات', 'key' => 'actions', 'sortable' => false],
  ];
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="countries-table">
    <thead>
      <tr>
        @foreach($headers as $h)
          <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}" class="{{ $h['key'] === 'actions' ? 'text-center' : '' }}">
            <div class="d-flex align-items-center gap-2 {{ $h['key'] === 'actions' ? 'justify-content-center' : '' }}">
              @if($h['key'] === 'select')
                <input type="checkbox" id="select-all" />
              @else
                <span>{{ $h['label'] }}</span>
              @endif
              @if($h['sortable'])
                <span class="text-nowrap">
                  <a href="#" class="text-secondary sort-asc" title="@lang('Sort Ascending')"><i class="bi bi-arrow-up"></i></a>
                  <a href="#" class="text-secondary sort-desc" title="@lang('Sort Descending')"><i class="bi bi-arrow-down"></i></a>
                </span>
              @endif
            </div>
          </th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @forelse($items as $i)
        <tr>
          <td><input type="checkbox" class="row-select" value="{{ $i->id }}" /></td>
          <td>{{ $i->id }}</td>
          <td>{{ $i->name }}</td>
          <td>{{ $i->key }}</td>
          <td>{{ $i->currency }}</td>
          <td>{{ $i->currency_code }}</td>
          <td>{{ $i->iso2 }}</td>
          <td>{{ $i->iso3 }}</td>
          <td>{{ $i->flag }}</td>
          <td class="text-center">
            <div class="btn-group" role="group">
              <a href="{{ route('dashboard.countries.edit', $i->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                <i class="bi bi-pencil"></i>
              </a>
              <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ $i->id }}" title="حذف">
                <i class="bi bi-trash"></i>
              </button>
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="{{ count($headers) }}" class="text-center text-muted">لا توجد بيانات</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<x-dashboard::pagination :items="$items" />
