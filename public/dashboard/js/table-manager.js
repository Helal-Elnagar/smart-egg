/**
 * TableManager - Reusable CRUD table management class
 * Handles filters, sorting, pagination, AJAX refresh, and delete operations
 * 
 * @author Dashboard Team
 * @version 1.0.0
 */

class TableManager {
    /**
     * Initialize TableManager
     * @param {Object} config - Configuration object
     * @param {string} config.prefix - Table prefix/ID (e.g., 'users', 'categories')
     * @param {string} config.route - AJAX route URL
     * @param {Array} config.sortableColumns - Array of sortable column keys
     * @param {Object} config.defaultSort - Default sort config {by: 'id', dir: 'desc'}
     * @param {Array} config.filters - Available filters ['search', 'status', 'date_from', 'date_to', 'per_page']
     * @param {number} config.defaultPerPage - Default rows per page (default: 10)
     * @param {number} config.searchDebounce - Search debounce delay in ms (default: 300)
     * @param {Function} config.onBeforeRefresh - Callback before refresh
     * @param {Function} config.onAfterRefresh - Callback after refresh
     * @param {Object} config.deleteConfig - DeleteManager configuration overrides
     */
    constructor(config) {
        // Validate required config
        if (!config.prefix) throw new Error('TableManager: prefix is required');
        if (!config.route) throw new Error('TableManager: route is required');

        // Store configuration
        this.config = {
            prefix: config.prefix,
            route: config.route,
            sortableColumns: config.sortableColumns || [],
            defaultSort: config.defaultSort || { by: 'id', dir: 'desc' },
            filters: config.filters || ['search', 'per_page'],
            defaultPerPage: config.defaultPerPage || 10,
            searchDebounce: config.searchDebounce || 300,
            onBeforeRefresh: config.onBeforeRefresh || null,
            onAfterRefresh: config.onAfterRefresh || null,
            deleteConfig: config.deleteConfig || {}
        };

        // State management
        this.state = {
            sortBy: this.config.defaultSort.by,
            sortDir: this.config.defaultSort.dir,
            page: 1
        };

        // DOM element references
        this.elements = this._initializeElements();

        // Search debounce timer
        this.searchTimer = null;

        // Initialize
        this._attachEventListeners();
        this._initializeDeleteManager();
        this._attachTableEvents();
        this._attachSelectionListeners();
        this._toggleBulkVisibility();
    }

    /**
     * Initialize DOM element references
     * @private
     */
    _initializeElements() {
        const p = this.config.prefix;
        return {
            wrapper: document.getElementById(`${p}-table-wrapper`),
            search: document.getElementById(`${p}-search`),
            perPage: document.getElementById(`${p}-per-page`),
            status: document.getElementById(`${p}-status`),
            dateFrom: document.getElementById(`${p}-date-from`),
            dateTo: document.getElementById(`${p}-date-to`),
            bulkBtn: document.getElementById(`${p}-delete-selected`),
            resetBtn: document.getElementById(`${p}-reset-filters`)
        };
    }

    /**
     * Build query string from current state and filters
     * @private
     */
    _buildQuery() {
        const params = new URLSearchParams();
        const { search, perPage, status, dateFrom, dateTo } = this.elements;

        // Add sorting
        params.set('sort_by', this.state.sortBy);
        params.set('sort_dir', this.state.sortDir);
        params.set('page', this.state.page);

        // Add search
        if (search && search.value.trim()) {
            params.set('q', search.value.trim());
        }

        // Add per page
        if (perPage) {
            params.set('per_page', perPage.value);
        }

        // Add status filter
        if (status && status.value !== '') {
            params.set('status', status.value);
        }

        // Add date filters
        if (dateFrom && dateFrom.value) {
            params.set('date_from', dateFrom.value);
        }
        if (dateTo && dateTo.value) {
            params.set('date_to', dateTo.value);
        }

        return params.toString();
    }

    /**
     * Refresh table via AJAX
     * @public
     */
    async refresh() {
        try {
            // Call before refresh callback
            if (this.config.onBeforeRefresh) {
                this.config.onBeforeRefresh(this);
            }

            const response = await fetch(`${this.config.route}?${this._buildQuery()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            this.elements.wrapper.innerHTML = data.html;

            // Re-attach events after DOM update
            this._attachTableEvents();
            this._attachSelectionListeners();
            this._toggleBulkVisibility();

            // Call after refresh callback
            if (this.config.onAfterRefresh) {
                this.config.onAfterRefresh(this, data);
            }

        } catch (error) {
            console.error('TableManager refresh error:', error);
            this.elements.wrapper.innerHTML = '<div class="alert alert-danger">حدث خطأ أثناء تحميل البيانات</div>';

            if (typeof showToast === 'function') {
                showToast('error', 'حدث خطأ أثناء تحميل البيانات');
            }
        }
    }

    /**
     * Attach event listeners for filters
     * @private
     */
    _attachEventListeners() {
        const { search, perPage, status, dateFrom, dateTo, resetBtn } = this.elements;

        // Search input with debouncing
        if (search && this.config.filters.includes('search')) {
            search.addEventListener('input', () => {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => {
                    this.state.page = 1;
                    this.refresh();
                }, this.config.searchDebounce);
            });
        }

        // Per page selector
        if (perPage && this.config.filters.includes('per_page')) {
            perPage.addEventListener('change', () => {
                this.state.page = 1;
                this.refresh();
            });
        }

        // Status filter
        if (status && this.config.filters.includes('status')) {
            status.addEventListener('change', () => {
                this.state.page = 1;
                this.refresh();
            });
        }

        // Date from filter
        if (dateFrom && this.config.filters.includes('date_from')) {
            dateFrom.addEventListener('change', () => {
                this.state.page = 1;
                this.refresh();
            });
        }

        // Date to filter
        if (dateTo && this.config.filters.includes('date_to')) {
            dateTo.addEventListener('change', () => {
                this.state.page = 1;
                this.refresh();
            });
        }

        // Reset filters button
        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                this.resetFilters();
            });
        }
    }

    /**
     * Attach table-specific events (sorting, pagination)
     * @private
     */
    _attachTableEvents() {
        const wrapper = this.elements.wrapper;
        if (!wrapper) return;

        // Attach sorting events
        this.config.sortableColumns.forEach(column => {
            const ascBtn = wrapper.querySelector(`[data-sort="${column}"][data-dir="asc"]`);
            const descBtn = wrapper.querySelector(`[data-sort="${column}"][data-dir="desc"]`);

            if (ascBtn) {
                ascBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.state.sortBy = column;
                    this.state.sortDir = 'asc';
                    this.state.page = 1;
                    this.refresh();
                });
            }

            if (descBtn) {
                descBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.state.sortBy = column;
                    this.state.sortDir = 'desc';
                    this.state.page = 1;
                    this.refresh();
                });
            }
        });

        // Attach pagination events
        wrapper.addEventListener('click', (e) => {
            if (e.target.matches('.page-link')) {
                e.preventDefault();
                const newPage = parseInt(e.target.getAttribute('data-page'), 10);
                if (newPage > 0) {
                    this.state.page = newPage;
                    this.refresh();
                }
            }
        });
    }

    /**
     * Attach selection listeners for checkboxes
     * @private
     */
    _attachSelectionListeners() {
        const wrapper = this.elements.wrapper;
        if (!wrapper) return;

        // Use event delegation for dynamic checkboxes
        if (!wrapper.dataset.selectionDelegated) {
            wrapper.addEventListener('change', (e) => {
                if (e.target.matches('#select-all') || e.target.matches('.row-select')) {
                    this._toggleBulkVisibility();
                }
            });
            wrapper.dataset.selectionDelegated = '1';
        }
    }

    /**
     * Toggle bulk delete button visibility
     * @private
     */
    _toggleBulkVisibility() {
        const wrapper = this.elements.wrapper;
        const bulkBtn = this.elements.bulkBtn;

        if (!wrapper || !bulkBtn) return;

        const selectedCount = Array.from(wrapper.querySelectorAll('.row-select'))
            .filter(cb => cb.checked).length;

        if (selectedCount > 0) {
            bulkBtn.classList.remove('d-none');
        } else {
            bulkBtn.classList.add('d-none');
        }
    }

    /**
     * Initialize DeleteManager for delete operations
     * @private
     */
    _initializeDeleteManager() {
        // Check if DeleteManager is available
        if (typeof DeleteManager === 'undefined') {
            console.warn('TableManager: DeleteManager not found. Delete functionality will not be available.');
            return;
        }

        const defaultConfig = {
            baseUrl: this.config.route,
            bulkUrl: this.config.route,
            wrapperSelector: `#${this.config.prefix}-table-wrapper`,
            selectAllId: '#select-all',
            rowCheckboxClass: '.row-select',
            deleteOneBtnClass: '.delete-one-btn',
            bulkDeleteBtnId: `#${this.config.prefix}-delete-selected`,
            refreshFn: () => this.refresh(),
            singleModalId: '#deleteOneModal',
            bulkModalId: '#deleteAllModal',
            singleConfirmId: '#confirmDeleteOne',
            bulkConfirmId: '#confirmDeleteAll'
        };

        // Merge with custom delete config
        const deleteConfig = { ...defaultConfig, ...this.config.deleteConfig };

        this.deleteManager = new DeleteManager(deleteConfig);
        this.deleteManager.attach();
    }

    /**
     * Reset all filters to default values
     * @public
     */
    resetFilters() {
        const { search, perPage, status, dateFrom, dateTo } = this.elements;

        // Clear all filter inputs
        if (search) search.value = '';
        if (perPage) perPage.value = this.config.defaultPerPage.toString();
        if (status) status.value = '';
        if (dateFrom) dateFrom.value = '';
        if (dateTo) dateTo.value = '';

        // Reset to first page
        this.state.page = 1;

        // Refresh table
        this.refresh();

        // Show success message
        if (typeof showToast === 'function') {
            showToast('success', 'تم إعادة تعيين الفلاتر بنجاح');
        }
    }

    /**
     * Get current state
     * @public
     */
    getState() {
        return { ...this.state };
    }

    /**
     * Set state and optionally refresh
     * @public
     */
    setState(newState, refresh = true) {
        this.state = { ...this.state, ...newState };
        if (refresh) {
            this.refresh();
        }
    }

    /**
     * Destroy the TableManager instance
     * @public
     */
    destroy() {
        // Clear search timer
        if (this.searchTimer) {
            clearTimeout(this.searchTimer);
        }

        // Remove event listeners (would need to track them for proper cleanup)
        // For now, just clear references
        this.elements = null;
        this.deleteManager = null;
    }
}

// Make TableManager available globally
if (typeof window !== 'undefined') {
    window.TableManager = TableManager;
}

