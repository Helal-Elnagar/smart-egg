@php
  // expects $roles (LengthAwarePaginator)
  $headers = [
    ['label' => '', 'key' => 'select', 'sortable' => false],
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => 'الاسم', 'key' => 'name', 'sortable' => true],
    // ['label' => 'الجوال', 'key' => 'phone', 'sortable' => false],
    // ['label' => 'البريد الإلكتروني', 'key' => 'email', 'sortable' => true],
    // ['label' => 'الحالة', 'key' => 'is_active', 'sortable' => true],
    ['label' => 'الإجراءات', 'key' => 'actions', 'sortable' => false],
  ];
  $query = request()->query();
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="roles-table">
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
    @forelse($roles as $u)
      <tr>
        <td><input type="checkbox" class="row-select" value="{{ $u->id }}" /></td>
        <td>{{ $u->id }}</td>
        <td>{{ $u->name }}</td>
        {{-- <td>{{ $u->phone }}</td>
        <td>{{ $u->email }}</td> --}}
        {{-- <td>
          <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">{{ $u->is_active ? 'نشط' : 'غير نشط' }}</span>
        </td> --}}
        <td class="text-center">
          <div class="btn-group" role="group">
            <a href="{{ route('dashboard.roles.edit', $u->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
              <i class="bi bi-pencil"></i>
            </a>
            <button type="button" class="btn btn-sm btn-outline-danger delete-one-btn" data-id="{{ $u->id }}" title="حذف">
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

<x-dashboard::pagination :items="$roles" />