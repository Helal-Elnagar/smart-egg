/**
 * AjaxDataTable - Universal AJAX Table Manager with Dynamic Filters
 * Handles search, filters, sorting, pagination, and delete operations
 */
if (typeof window.AjaxDataTable === 'undefined') {
    window.AjaxDataTable = class AjaxDataTable {
        constructor(config) {
            this.config = {
                prefix: '',
                route: '',
                deleteRoute: null,
                searchDebounce: 300,
                retryAttempts: 3,
                timeout: 15000,
                ...config
            };

            this.state = {
                page: 1,
                retryCount: 0
            };

            this.elements = this._initializeElements();
            this._attachEventListeners();
            this._initializeTable();
        }

        /**
         * Initialize DOM elements
         */
        _initializeElements() {
            const prefix = this.config.prefix;
            return {
                wrapper: document.getElementById(`${prefix}-table-wrapper`),
                searchInputs: document.querySelectorAll('.search-input'),
                resetBtn: document.getElementById(`${prefix}-reset-filters`),
                bulkDeleteBtn: document.getElementById(`${prefix}-delete-selected`),
            };
        }

        /**
         * Attach event listeners
         */
        _attachEventListeners() {
            // Search inputs with debouncing for text inputs
            this.elements.searchInputs.forEach(input => {
                if (input.type === 'text' || input.type === 'search') {
                    let timeout;
                    input.addEventListener('input', () => {
                        clearTimeout(timeout);
                        timeout = setTimeout(() => {
                            this.state.page = 1;
                            this.refresh();
                        }, this.config.searchDebounce);
                    });
                } else {
                    input.addEventListener('change', () => {
                        this.state.page = 1;
                        this.refresh();
                    });
                }
            });

            // Reset filters button
            if (this.elements.resetBtn) {
                this.elements.resetBtn.addEventListener('click', () => this.resetFilters());
            }

            // Table events (pagination, sorting) - using event delegation
            this._attachTableEvents();

            // Selection events for bulk delete
            this._attachSelectionListeners();
        }

        /**
         * Attach table-specific events (pagination, sorting)
         */
        _attachTableEvents() {
            if (!this.elements.wrapper) return;

            // Pagination clicks
            this.elements.wrapper.addEventListener('click', (e) => {
                const pageLink = e.target.closest('a.page-link');
                if (pageLink) {
                    e.preventDefault();

                    // Check if parent li is disabled
                    const parentLi = pageLink.closest('li.page-item');
                    if (parentLi && parentLi.classList.contains('disabled')) {
                        return;
                    }

                    // Try to get page from data-page attribute first
                    let page = pageLink.getAttribute('data-page');

                    // If not found, try to extract from href
                    if (!page) {
                        const href = pageLink.getAttribute('href');
                        if (href && href.includes('page=')) {
                            page = href.split('page=')[1];
                        }
                    }

                    // Parse and validate page number
                    page = parseInt(page, 10);
                    if (!isNaN(page) && page >= 1) {
                        this.state.page = page;
                        this.refresh();
                    }
                }

                // Sort clicks
                const sortBtn = e.target.closest('.sort-asc, .sort-desc');
                if (sortBtn) {
                    e.preventDefault();
                    const th = sortBtn.closest('th');
                    if (th) {
                        const sortBy = th.getAttribute('data-key');
                        const sortDir = sortBtn.classList.contains('sort-asc') ? 'asc' : 'desc';
                        
                        // Add sort parameters to search inputs
                        this._setSortParams(sortBy, sortDir);
                        this.state.page = 1;
                        this.refresh();
                    }
                }
            });

            // Select all checkbox
            this.elements.wrapper.addEventListener('change', (e) => {
                if (e.target.matches('#select-all')) {
                    const checkboxes = this.elements.wrapper.querySelectorAll('.row-select');
                    checkboxes.forEach(cb => cb.checked = e.target.checked);
                    this._toggleBulkVisibility();
                } else if (e.target.matches('.row-select')) {
                    this._toggleBulkVisibility();
                }
            });
        }

        /**
         * Attach selection listeners for bulk operations
         */
        _attachSelectionListeners() {
            // Already handled in _attachTableEvents via event delegation
        }

        /**
         * Set sort parameters
         */
        _setSortParams(sortBy, sortDir) {
            // Store in hidden inputs or data attributes
            if (!this.sortByInput) {
                this.sortByInput = document.createElement('input');
                this.sortByInput.type = 'hidden';
                this.sortByInput.name = 'sort_by';
                this.sortByInput.className = 'search-input';
                this.elements.wrapper.appendChild(this.sortByInput);
            }
            if (!this.sortDirInput) {
                this.sortDirInput = document.createElement('input');
                this.sortDirInput.type = 'hidden';
                this.sortDirInput.name = 'sort_dir';
                this.sortDirInput.className = 'search-input';
                this.elements.wrapper.appendChild(this.sortDirInput);
            }
            
            this.sortByInput.value = sortBy;
            this.sortDirInput.value = sortDir;
        }

        /**
         * Build search array from all search inputs
         */
        _buildSearchArray() {
            const searchArray = {};
            this.elements.searchInputs.forEach(input => {
                const name = input.getAttribute('name');
                const value = input.value;
                if (name && value !== '') {
                    searchArray[name] = value;
                }
            });
            searchArray.page = this.state.page;
            return searchArray;
        }

        /**
         * Initialize table with retry mechanism
         */
        _initializeTable() {
            setTimeout(() => {
                this.refresh();
            }, 100);
        }

        /**
         * Refresh table data via AJAX
         */
        async refresh() {
            if (!navigator.onLine) {
                this._showNetworkError();
                return;
            }

            const searchArray = this._buildSearchArray();
            const queryString = new URLSearchParams(searchArray).toString();
            
            // Handle existing query parameters in route
            const separator = this.config.route.includes('?') ? '&' : '?';
            const url = `${this.config.route}${separator}${queryString}`;

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                
                if (data && data.html) {
                    this.elements.wrapper.innerHTML = data.html;
                    this.state.retryCount = 0;
                    this._toggleBulkVisibility();
                } else {
                    throw new Error('Invalid response format');
                }
            } catch (error) {
                console.error('AjaxDataTable refresh error:', error);
                
                if (this.state.retryCount < this.config.retryAttempts) {
                    this.state.retryCount++;
                    setTimeout(() => this.refresh(), 1000 * this.state.retryCount);
                } else {
                    this._showError();
                }
            }
        }

        /**
         * Reset all filters
         */
        resetFilters() {
            this.elements.searchInputs.forEach(input => {
                if (input.type === 'checkbox') {
                    input.checked = false;
                } else if (input.type === 'select-one') {
                    input.selectedIndex = 0;
                } else {
                    input.value = '';
                }
            });

            this.state.page = 1;
            this.refresh();

            // Show success message if toastr is available
            if (typeof showToast === 'function') {
                showToast('success', 'تم إعادة تعيين الفلاتر بنجاح');
            }
        }

        /**
         * Toggle bulk delete button visibility
         */
        _toggleBulkVisibility() {
            if (!this.elements.bulkDeleteBtn) return;

            const selected = Array.from(this.elements.wrapper.querySelectorAll('.row-select'))
                .filter(cb => cb.checked).length;

            if (selected > 0) {
                this.elements.bulkDeleteBtn.classList.remove('d-none');
            } else {
                this.elements.bulkDeleteBtn.classList.add('d-none');
            }
        }



        /**
         * Show error message
         */
        _showError() {
            if (!this.elements.wrapper) return;

            this.elements.wrapper.innerHTML = `
                <div class="card">
                    <div class="card-body text-center" style="padding: 3rem;">
                        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">خطأ في تحميل البيانات</h5>
                        <p class="text-muted">حدث خطأ أثناء تحميل البيانات. يرجى المحاولة مرة أخرى.</p>
                        <button class="btn btn-primary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise"></i> إعادة المحاولة
                        </button>
                    </div>
                </div>
            `;
        }

        /**
         * Show network error message
         */
        _showNetworkError() {
            if (!this.elements.wrapper) return;

            this.elements.wrapper.innerHTML = `
                <div class="card">
                    <div class="card-body text-center" style="padding: 3rem;">
                        <i class="bi bi-wifi-off text-danger" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">لا يوجد اتصال بالإنترنت</h5>
                        <p class="text-muted">يرجى التحقق من اتصالك بالإنترنت والمحاولة مرة أخرى.</p>
                        <button class="btn btn-primary" onclick="location.reload()">
                            <i class="bi bi-arrow-clockwise"></i> المحاولة مرة أخرى
                        </button>
                    </div>
                </div>
            `;
        }

        /**
         * Get current state
         */
        getState() {
            return { ...this.state };
        }

        /**
         * Destroy instance and remove event listeners
         */
        destroy() {
            // Remove event listeners
            this.elements.searchInputs.forEach(input => {
                input.replaceWith(input.cloneNode(true));
            });

            if (this.elements.resetBtn) {
                this.elements.resetBtn.replaceWith(this.elements.resetBtn.cloneNode(true));
            }
        }
    }
}

