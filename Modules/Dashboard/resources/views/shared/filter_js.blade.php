@once
@push('scripts')
<script>
// Generic Table Manager for AJAX-powered tables
window.TableManager = function(config){
  const tableId = config.tableId;
  const dataUrl = config.dataUrl;
  const headers = config.headers || [];
  const filters = config.filters || [];
  const actions = config.actions || null;

  const $table = document.getElementById(tableId);
  const $tbody = $table.querySelector('tbody');
  const $search = document.getElementById(`${tableId}-search`);
  const $perPage = document.getElementById(`${tableId}-per-page`);
  const $summary = document.getElementById(`${tableId}-summary`);
  const $pagination = document.getElementById(`${tableId}-pagination`);

  const state = {
    q: '',
    sort_by: config.defaultSortBy || (headers[0]?.key ?? 'id'),
    sort_dir: config.defaultSortDir || 'desc',
    per_page: parseInt(($perPage?.value ?? config.perPage ?? 10), 10),
    page: 1,
  };

  // attach filter inputs
  const filterElements = {};
  filters.forEach(f => {
    const el = document.getElementById(`${tableId}-filter-${f.name}`);
    if(el) filterElements[f.name] = el;
  });

  function buildQuery(){
    const p = new URLSearchParams();
    if(state.q) p.set('q', state.q);
    Object.keys(filterElements).forEach(name => {
      const val = filterElements[name].value;
      if(val !== '') p.set(name, val);
    });
    p.set('sort_by', state.sort_by);
    p.set('sort_dir', state.sort_dir);
    p.set('per_page', state.per_page);
    p.set('page', state.page);
    return p.toString();
  }

  async function fetchData(){
    try{
      $tbody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center text-muted">جاري التحميل...</td></tr>`;
      const res = await fetch(`${dataUrl}?${buildQuery()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      if(!res.ok) throw new Error('Network error');
      const json = await res.json();
      renderRows(json.data || []);
      renderMeta(json.meta || {});
    }catch(err){
      console.error(err);
      $tbody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center text-danger">حصل خطأ أثناء التحميل</td></tr>`;
    }
  }

  function renderCell(row, header){
    const key = header.key;
    const renderer = header.renderer || 'text';
    const value = row[key];
    if(renderer === 'booleanBadge'){
      const truthy = !!value;
      const text = truthy ? (header.trueText || 'True') : (header.falseText || 'False');
      const cls = truthy ? (header.trueClass || 'bg-success') : (header.falseClass || 'bg-danger');
      return `<span class="badge ${cls}">${text}</span>`;
    }
    if(renderer === 'actions' && actions){
      const id = row[actions.idKey || 'id'];
      const editUrl = (actions.editUrlBase || '').replace(':id', id);
      const delHandler = actions.deleteHandler || 'confirmDelete';
      return `
        <div class="btn-group" role="group">
          ${actions.editUrlBase ? `<a href="${editUrl}" class="btn btn-sm btn-outline-primary" title="تعديل"><i class="bi bi-pencil"></i></a>` : ''}
          <button type="button" class="btn btn-sm btn-outline-danger" onclick="${delHandler}(${id})" title="حذف"><i class="bi bi-trash"></i></button>
        </div>
      `;
    }
    return (value ?? '').toString();
  }

  function renderRows(rows){
    if(!rows.length){
      $tbody.innerHTML = `<tr><td colspan="${headers.length}" class="text-center text-muted">لا توجد بيانات</td></tr>`;
      return;
    }
    const html = rows.map(row => {
      return `<tr>` + headers.map(h => `<td class="${h.class || ''}">${renderCell(row, h)}</td>`).join('') + `</tr>`;
    }).join('');
    $tbody.innerHTML = html;
  }

  function renderMeta(meta){
    const total = meta.total || 0;
    const from = meta.from || 0;
    const to = meta.to || 0;
    const current = meta.current_page || 1;
    const last = meta.last_page || 1;
    if($summary) $summary.textContent = `عرض ${from}–${to} من ${total}`;

    const items = [];
    const prevDisabled = current <= 1 ? ' disabled' : '';
    const nextDisabled = current >= last ? ' disabled' : '';
    items.push(`<li class="page-item${prevDisabled}"><a class="page-link" data-page="${current-1}" href="#">السابق</a></li>`);
    // Only show current page number
    items.push(`<li class="page-item active"><a class="page-link" href="#">${current}</a></li>`);
    items.push(`<li class="page-item${nextDisabled}"><a class="page-link" data-page="${current+1}" href="#">التالي</a></li>`);
    if($pagination) $pagination.innerHTML = items.join('');
  }

  // events
  let searchTimer;
  if($search){
    $search.addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        state.q = $search.value.trim();
        state.page = 1;
        fetchData();
      }, 300);
    });
  }

  if($perPage){
    $perPage.addEventListener('change', () => {
      state.per_page = parseInt($perPage.value, 10) || 10;
      state.page = 1;
      fetchData();
    });
  }

  Object.keys(filterElements).forEach(name => {
    filterElements[name].addEventListener('change', () => {
      state.page = 1;
      fetchData();
    });
  });

  Array.from($table.querySelectorAll('th[data-sortable="1"]')).forEach(th => {
    const key = th.getAttribute('data-key');
    const ascBtn = th.querySelector('.sort-asc');
    const descBtn = th.querySelector('.sort-desc');
    if(ascBtn){
      ascBtn.addEventListener('click', () => {
        state.sort_by = key;
        state.sort_dir = 'asc';
        state.page = 1;
        fetchData();
      });
    }
    if(descBtn){
      descBtn.addEventListener('click', () => {
        state.sort_by = key;
        state.sort_dir = 'desc';
        state.page = 1;
        fetchData();
      });
    }
  });

  if($pagination){
    $pagination.addEventListener('click', (e) => {
      const a = e.target.closest('a.page-link');
      if(!a) return;
      e.preventDefault();
      const page = parseInt(a.getAttribute('data-page'), 10);
      if(!isNaN(page) && page >= 1){
        state.page = page;
        fetchData();
      }
    });
  }

  // initial
  fetchData();
};
</script>
@endpush
@endonce