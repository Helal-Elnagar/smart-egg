@php
  // Expected variables:
  // $tableId, $title, $icon, $headers (array of { key, label, sortable?, class?, renderer? }),
  // $filters (array of { name, label, type: 'select'|'text', options? }),
  // $perPage, $dataUrl, $actions (optional: { editUrlBase, deleteHandler, idKey })
@endphp

<div class="card mb-4" id="{{ $tableId }}-card">
  <div class="card-header d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center gap-2">
      @isset($icon)
        <i class="{{ $icon }}"></i>
      @endisset
      <span class="fw-bold">{{ $title ?? '' }}</span>
    </div>
    <div class="d-flex align-items-center gap-2">
      <input id="{{ $tableId }}-search" type="text" class="form-control form-control-sm" placeholder="بحث..." style="max-width: 240px;" />
      <select id="{{ $tableId }}-per-page" class="form-select form-select-sm" style="width: auto;">
        @foreach([10,25,50,100] as $n)
          <option value="{{ $n }}" {{ (isset($perPage) && $perPage==$n) ? 'selected' : '' }}>{{ $n }}</option>
        @endforeach
      </select>
    </div>
  </div>

  @if(!empty($filters))
  <div class="card-body pt-3 pb-0">
    <div class="row g-2">
      @foreach($filters as $f)
        <div class="col-auto">
          <label for="{{ $tableId }}-filter-{{ $f['name'] }}" class="form-label small mb-1">{{ $f['label'] }}</label>
          @if(($f['type'] ?? 'select') === 'select')
            <select id="{{ $tableId }}-filter-{{ $f['name'] }}" class="form-select form-select-sm">
              @foreach(($f['options'] ?? []) as $opt)
                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
              @endforeach
            </select>
          @else
            <input id="{{ $tableId }}-filter-{{ $f['name'] }}" type="text" class="form-control form-control-sm" />
          @endif
        </div>
      @endforeach
    </div>
  </div>
  @endif

  <div class="table-responsive">
    <table id="{{ $tableId }}" class="table table-striped table-hover align-middle mb-0">
      <thead>
        <tr>
          @foreach($headers as $h)
            <th scope="col" data-key="{{ $h['key'] }}" data-sortable="{{ ($h['sortable'] ?? false) ? 1 : 0 }}" class="{{ $h['class'] ?? '' }}">
              <div class="d-flex align-items-center gap-2">
                <span>{{ $h['label'] }}</span>
                @if(($h['sortable'] ?? false) === true)
                  <span class="text-nowrap">
                    <a href="#" class="text-secondary sort-asc" title="تصاعدي"><i class="bi bi-arrow-up"></i></a>
                    <a href="#" class="text-secondary sort-desc" title="تنازلي"><i class="bi bi-arrow-down"></i></a>
                  </span>
                @endif
              </div>
            </th>
          @endforeach
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <div class="card-footer d-flex align-items-center justify-content-between">
    <div id="{{ $tableId }}-summary" class="text-muted small">&nbsp;</div>
    <ul id="{{ $tableId }}-pagination" class="pagination pagination-sm mb-0"></ul>
  </div>
</div>

@include('dashboard::shared.filter_js')

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function(){
    window.TableManager({
      tableId: @json($tableId),
      dataUrl: @json($dataUrl),
      headers: @json($headers),
      filters: @json($filters ?? []),
      perPage: @json($perPage ?? 10),
      actions: @json($actions ?? null)
    });
  });

  // Default delete handler (can be overridden globally)
  window.confirmDelete = function(id){
    if(!confirm('هل أنت متأكد من حذف هذا السجل؟')) return;
    // Implement delete via fetch to your endpoint if needed
    alert('الحذف غير مفعل حالياً. عرّف المعالجة في actions.deleteHandler.');
  }
</script>
@endpush