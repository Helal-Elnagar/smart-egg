@php
  $headers = [
    ['label' => '#', 'key' => 'id', 'sortable' => true],
    ['label' => 'السجل', 'key' => 'log_name', 'sortable' => true],
    ['label' => 'الحدث', 'key' => 'event', 'sortable' => true],
    ['label' => 'الوصف', 'key' => 'description', 'sortable' => false],
    ['label' => 'العنصر', 'key' => 'subject', 'sortable' => false],
    ['label' => 'المنفذ', 'key' => 'causer', 'sortable' => false],
    ['label' => 'التاريخ', 'key' => 'created_at', 'sortable' => true],
  ];
@endphp

<div class="table-responsive">
  <table class="table table-striped table-hover align-middle mb-0" id="activity-table">
    <thead>
      <tr>
        @foreach($headers as $h)
          <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ $h['sortable'] ? 1 : 0 }}">
            <div class="d-flex align-items-center gap-2">
              <span>{{ $h['label'] }}</span>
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
    @forelse($items as $a)
      <tr>
        <td>{{ $a->id }}</td>
        <td>{{ __($a->log_name) }}</td>
        <td><span class="badge bg-info text-dark">{{ __("{$a->event}") }}</span></td>
        <td>{{ $a->description }}</td>
        <td>
          {{ __(class_basename($a->subject_type)) }}
          @if($a->subject_id)
            #{{ $a->subject_id }}
          @endif
        </td>
        <td>
          @if($a->causer)
            {{ __(class_basename($a->causer_type)) }} #{{ $a->causer_id }}
            @if(method_exists($a->causer, 'getAttribute'))
              - {{ $a->causer->getAttribute('name') ?? $a->causer->getAttribute('email') ?? '' }}
            @endif
          @else
            —
          @endif
        </td>
        <td>{{ $a->created_at?->format('Y-m-d H:i') }}</td>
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
