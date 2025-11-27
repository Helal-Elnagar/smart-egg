@props([
    'headers' => [],
    'rows' => [],
    'title' => '',
    'icon' => 'bi-table',
    'filters' => [],
    'searchable' => true,
    'perPage' => 10,
    'showPerPage' => true,
])

<div class="card border-0 shadow-sm">
    <!-- Card Header -->
    <div class="card-header bg-white border-bottom py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h5 class="mb-0 fw-bold text-dark">
                <i class="{{ $icon }} me-2 text-primary"></i>
                {{ $title }}
            </h5>
            
            <!-- Filters Section -->
            @if($searchable || count($filters) > 0)
            <div class="d-flex gap-2 align-items-center flex-wrap">
                <!-- Search Box -->
                @if($searchable)
                <div class="input-group" style="width: 250px;">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 table-search" placeholder="بحث...">
                </div>
                @endif

                <!-- Custom Filters -->
                @foreach($filters as $filter)
                <div class="filter-item">
                    @if($filter['type'] === 'select')
                    <select class="form-select table-filter" data-filter="{{ $filter['name'] }}" style="min-width: 150px;">
                        <option value="">{{ $filter['label'] }}</option>
                        @foreach($filter['options'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @elseif($filter['type'] === 'date')
                    <input type="date" class="form-control table-filter" data-filter="{{ $filter['name'] }}" placeholder="{{ $filter['label'] }}">
                    @elseif($filter['type'] === 'daterange')
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control table-filter" data-filter="{{ $filter['name'] }}_from" placeholder="من">
                        <input type="date" class="form-control table-filter" data-filter="{{ $filter['name'] }}_to" placeholder="إلى">
                    </div>
                    @endif
                </div>
                @endforeach

                <!-- Reset Filters Button -->
                @if(count($filters) > 0)
                <button type="button" class="btn btn-outline-secondary btn-sm reset-filters">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    إعادة تعيين
                </button>
                @endif
            </div>
            @endif
        </div>
    </div>

    <!-- Card Body -->
    <div class="card-body p-0">
        <!-- Per Page Selector -->
        @if($showPerPage)
        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-bottom bg-light">
            <div class="d-flex align-items-center gap-2">
                <label class="mb-0 text-muted small">عرض</label>
                <select class="form-select form-select-sm per-page-select" style="width: 80px;">
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                </select>
                <label class="mb-0 text-muted small">سجل</label>
            </div>
            <div class="text-muted small">
                <span class="showing-info">عرض <span class="showing-from">1</span> إلى <span class="showing-to">{{ min($perPage, count($rows)) }}</span> من <span class="total-rows">{{ count($rows) }}</span> سجل</span>
            </div>
        </div>
        @endif

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle custom-table">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        @foreach($headers as $header)
                        <th class="fw-bold text-dark py-3 px-4 {{ $header['sortable'] ?? false ? 'sortable' : '' }}" 
                            data-column="{{ $header['key'] ?? '' }}"
                            style="{{ $header['width'] ?? '' ? 'width: ' . $header['width'] : '' }}">
                            {{ $header['label'] }}
                            @if($header['sortable'] ?? false)
                            <i class="bi bi-arrow-down-up ms-1 text-muted sort-icon"></i>
                            @endif
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="table-body">
                    @forelse($rows as $index => $row)
                    <tr class="table-row" data-index="{{ $index }}">
                        @foreach($headers as $header)
                        <td class="px-4 {{ $header['class'] ?? 'text-dark' }}" data-column="{{ $header['key'] ?? '' }}">
                            @if(isset($header['key']) && isset($row[$header['key']]))
                                {!! $row[$header['key']] !!}
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @empty
                    <tr class="no-data-row">
                        <td colspan="{{ count($headers) }}" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-4 d-block mb-3"></i>
                            <p class="mb-0">لا توجد بيانات لعرضها</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if(count($rows) > $perPage)
        <div class="d-flex justify-content-between align-items-center px-4 py-3 border-top bg-light">
            <div>
                <button type="button" class="btn btn-sm btn-outline-primary prev-page" disabled>
                    <i class="bi bi-chevron-right"></i>
                    السابق
                </button>
            </div>
            <div class="pagination-info">
                <span class="text-muted small">صفحة <span class="current-page">1</span> من <span class="total-pages">{{ ceil(count($rows) / $perPage) }}</span></span>
            </div>
            <div>
                <button type="button" class="btn btn-sm btn-outline-primary next-page">
                    التالي
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .custom-table th.sortable {
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s;
    }

    .custom-table th.sortable:hover {
        background-color: #e9ecef !important;
    }

    .custom-table th.sortable.asc .sort-icon::before {
        content: "\f145";
        font-family: "bootstrap-icons";
    }

    .custom-table th.sortable.desc .sort-icon::before {
        content: "\f149";
        font-family: "bootstrap-icons";
    }

    .custom-table th.sortable .sort-icon {
        font-size: 0.8rem;
        transition: transform 0.2s;
    }

    .table-row.hidden {
        display: none;
    }

    .filter-item {
        min-width: 150px;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tables = document.querySelectorAll('.custom-table');
    
    tables.forEach(table => {
        const card = table.closest('.card');
        const searchInput = card.querySelector('.table-search');
        const filterSelects = card.querySelectorAll('.table-filter');
        const resetBtn = card.querySelector('.reset-filters');
        const perPageSelect = card.querySelector('.per-page-select');
        const prevBtn = card.querySelector('.prev-page');
        const nextBtn = card.querySelector('.next-page');
        const sortableHeaders = card.querySelectorAll('th.sortable');
        
        let currentPage = 1;
        let perPage = parseInt(perPageSelect?.value || 10);
        let allRows = Array.from(table.querySelectorAll('.table-row'));
        let filteredRows = [...allRows];
        
        // Search functionality
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                filterTable();
            });
        }
        
        // Filter functionality
        filterSelects.forEach(select => {
            select.addEventListener('change', function() {
                filterTable();
            });
        });
        
        // Reset filters
        if (resetBtn) {
            resetBtn.addEventListener('click', function() {
                if (searchInput) searchInput.value = '';
                filterSelects.forEach(select => select.value = '');
                filterTable();
            });
        }
        
        // Per page change
        if (perPageSelect) {
            perPageSelect.addEventListener('change', function() {
                perPage = parseInt(this.value);
                currentPage = 1;
                updatePagination();
            });
        }
        
        // Pagination buttons
        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    updatePagination();
                }
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                const totalPages = Math.ceil(filteredRows.length / perPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    updatePagination();
                }
            });
        }
        
        // Sorting functionality
        sortableHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const column = this.dataset.column;
                const isAsc = this.classList.contains('asc');
                
                // Remove sorting from other headers
                sortableHeaders.forEach(h => h.classList.remove('asc', 'desc'));
                
                // Toggle sorting
                if (isAsc) {
                    this.classList.remove('asc');
                    this.classList.add('desc');
                    sortTable(column, 'desc');
                } else {
                    this.classList.remove('desc');
                    this.classList.add('asc');
                    sortTable(column, 'asc');
                }
            });
        });
        
        function filterTable() {
            const searchTerm = searchInput?.value.toLowerCase() || '';
            const filters = {};
            
            filterSelects.forEach(select => {
                const filterName = select.dataset.filter;
                const filterValue = select.value;
                if (filterValue) {
                    filters[filterName] = filterValue;
                }
            });
            
            filteredRows = allRows.filter(row => {
                // Search filter
                if (searchTerm) {
                    const rowText = row.textContent.toLowerCase();
                    if (!rowText.includes(searchTerm)) return false;
                }
                
                // Custom filters
                for (let filterName in filters) {
                    const cell = row.querySelector(`[data-column="${filterName}"]`);
                    if (cell) {
                        const cellValue = cell.textContent.toLowerCase();
                        const filterValue = filters[filterName].toLowerCase();
                        if (!cellValue.includes(filterValue)) return false;
                    }
                }
                
                return true;
            });
            
            currentPage = 1;
            updatePagination();
        }
        
        function sortTable(column, direction) {
            filteredRows.sort((a, b) => {
                const aCell = a.querySelector(`[data-column="${column}"]`);
                const bCell = b.querySelector(`[data-column="${column}"]`);
                
                const aValue = aCell?.textContent.trim() || '';
                const bValue = bCell?.textContent.trim() || '';
                
                if (direction === 'asc') {
                    return aValue.localeCompare(bValue, 'ar');
                } else {
                    return bValue.localeCompare(aValue, 'ar');
                }
            });
            
            updatePagination();
        }
        
        function updatePagination() {
            const totalPages = Math.ceil(filteredRows.length / perPage);
            const start = (currentPage - 1) * perPage;
            const end = start + perPage;
            
            // Hide all rows
            allRows.forEach(row => row.classList.add('hidden'));
            
            // Show filtered and paginated rows
            filteredRows.slice(start, end).forEach(row => row.classList.remove('hidden'));
            
            // Update pagination info
            const showingFrom = card.querySelector('.showing-from');
            const showingTo = card.querySelector('.showing-to');
            const totalRowsSpan = card.querySelector('.total-rows');
            const currentPageSpan = card.querySelector('.current-page');
            const totalPagesSpan = card.querySelector('.total-pages');
            
            if (showingFrom) showingFrom.textContent = filteredRows.length > 0 ? start + 1 : 0;
            if (showingTo) showingTo.textContent = Math.min(end, filteredRows.length);
            if (totalRowsSpan) totalRowsSpan.textContent = filteredRows.length;
            if (currentPageSpan) currentPageSpan.textContent = currentPage;
            if (totalPagesSpan) totalPagesSpan.textContent = totalPages;
            
            // Update button states
            if (prevBtn) prevBtn.disabled = currentPage === 1;
            if (nextBtn) nextBtn.disabled = currentPage === totalPages || totalPages === 0;
            
            // Show/hide no data row
            const noDataRow = table.querySelector('.no-data-row');
            if (noDataRow) {
                noDataRow.style.display = filteredRows.length === 0 ? '' : 'none';
            }
        }
        
        // Initial pagination
        updatePagination();
    });
});
</script>
@endpush

