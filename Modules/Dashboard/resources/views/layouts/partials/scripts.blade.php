<!-- JavaScript Files -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<!-- Bootstrap 5.3.3 Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!-- Select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<!-- Flatpickr (Modern Date Picker) -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/ar.js"></script>

<!-- intl-tel-input -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/intlTelInput.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- jQuery Validation Plugin + Arabic messages -->
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/localization/messages_ar.min.js"></script>
  <script src="{{ asset('dashboard-assets/js/form-vali.js') }}"></script>

<!-- Custom Dashboard Scripts -->
<script>
    // Toastr Configuration
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-top-left",
        "preventDuplicates": false,
        "onclick": null,
        "showDuration": "300",
        "hideDuration": "1000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut",
        "rtl": true
    };

    // Initialize Select2
    $(document).ready(function() {
        $('.select2').select2({
            theme: 'bootstrap-5',
            dir: 'rtl',
            language: 'ar'
        });

        // Initialize Flatpickr
        flatpickr('.datepicker', {
            locale: 'ar',
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'F j, Y'
        });

        // Initialize DataTables
        if ($.fn.DataTable) {
            $('.data-table').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json'
                },
                pageLength: 10,
                order: [[0, 'desc']]
            });
        }

        $('form.needs-validation').each(function(){
            var $form = $(this);
            var validator = $form.data('validator') || $form.validate({
                ignore: [],
                focusInvalid: false,
                errorElement: 'div',
                errorClass: 'invalid-feedback d-block',
                highlight: function(el){
                    $(el).addClass('is-invalid').removeClass('is-valid');
                },
                unhighlight: function(el){
                    $(el).removeClass('is-invalid').addClass('is-valid');
                },
                errorPlacement: function(error, element){
                    var col = element.closest('.col-md-6, .col-md-4, .col-12, .form-group');
                    var container = col.find('[data-error-for="'+ element.attr('name') +'"]').first();
                    if (container.length){
                        container.html(error);
                        return;
                    }
                    var invalidFeedback = col.find('.invalid-feedback').first();
                    if (invalidFeedback.length){
                        invalidFeedback.text(error.text()).addClass('d-block');
                        return;
                    }
                    error.insertAfter(element);
                }
            });
            $form.on('submit', function(e){
                if(!$form.valid()){
                    e.preventDefault();
                    e.stopPropagation();
                }
            });
        });

        // Initialize Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Initialize Popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });

        // Mobile Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.querySelector('[data-bs-toggle="offcanvas"]');
        const sidebarClose = document.querySelector('.sidebar-close');
        const mainWrapper = document.querySelector('.main-wrapper');

        if (sidebarToggle && sidebar) {
            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.add('show');
                // Add backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'sidebar-backdrop';
                backdrop.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    this.remove();
                });
                document.body.appendChild(backdrop);
            });
        }

        if (sidebarClose && sidebar) {
            sidebarClose.addEventListener('click', function() {
                sidebar.classList.remove('show');
                const backdrop = document.querySelector('.sidebar-backdrop');
                if (backdrop) {
                    backdrop.remove();
                }
            });
        }

        // Close sidebar when clicking on a link (mobile only)
        if (window.innerWidth < 992) {
            const sidebarLinks = sidebar?.querySelectorAll('.nav-link');
            sidebarLinks?.forEach(link => {
                link.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    const backdrop = document.querySelector('.sidebar-backdrop');
                    if (backdrop) {
                        backdrop.remove();
                    }
                });
            });
        }
    });

    (function(){
        if (!window.intlTelInput) return;
        document.querySelectorAll('.tel-input').forEach(function(input){
            const initialCode = input.getAttribute('data-country-code') || '966';
            const iti = window.intlTelInput(input, {
                initialCountry: 'sa',
                onlyCountries: ['sa'],
                allowDropdown: false,
                separateDialCode: true,
                nationalMode: true,
                utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js'
            });
            const hidden = input.parentElement.querySelector('input[name="country_code"]') || document.getElementById('country_code_hidden');
            function sync(){
                const data = iti.getSelectedCountryData();
                if (hidden && data && data.dialCode) hidden.value = '+' + data.dialCode;
            }
            // Set default SA if not provided
            sync();
            input.addEventListener('countrychange', sync);
            input.addEventListener('blur', sync);
        });
    })();

    // Helper function to show toast notifications
    function showToast(type, message, title = '') {
        switch(type) {
            case 'success':
                toastr.success(message, title || 'نجاح');
                break;
            case 'error':
                toastr.error(message, title || 'خطأ');
                break;
            case 'warning':
                toastr.warning(message, title || 'تحذير');
                break;
            case 'info':
                toastr.info(message, title || 'معلومة');
                break;
            default:
                toastr.info(message, title);
        }
    }

    // Confirm delete with modern modal
    function confirmDelete(message = 'هل أنت متأكد من الحذف؟') {
        return confirm(message);
    }

    // Toggle boolean field via AJAX
    function toggleBoolean(checkbox, url) {
        const isChecked = checkbox.checked;

        // Disable checkbox during request
        checkbox.disabled = true;

        $.ajax({
            url: url,
            type: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Re-enable checkbox
                checkbox.disabled = false;

                // Show success message
                if (response.message) {
                    showToast('success', response.message);
                } else {
                    showToast('success', '{{ __("Updated Successfully") }}');
                }
            },
            error: function(xhr) {
                // Revert checkbox state on error
                checkbox.checked = !isChecked;
                checkbox.disabled = false;

                // Show error message
                const errorMessage = xhr.responseJSON?.message || '{{ __("Error Occurred") }}';
                showToast('error', errorMessage);
            }
        });
    }

    // Theme Color: apply DB setting globally and bind picker when present
    $(document).ready(function() {
        const initialColor = @json(setting('theme_primary_color', '#667eea'));

        function applyTheme(color){
            document.documentElement.style.setProperty('--bs-primary', color);
            document.documentElement.style.setProperty('--primary-color', color);
            document.documentElement.style.setProperty('--bs-link-color', color);
            document.documentElement.style.setProperty('--bs-link-hover-color', adjustColor(color, -20));
            const rgb = hexToRgb(color);
            if (rgb) {
                document.documentElement.style.setProperty('--bs-primary-rgb', rgb.join(', '));
            }
            const sidebar = $('.sidebar');
            if (sidebar.length) {
                const darkerColor = adjustColor(color, -20);
                sidebar.css('background', `linear-gradient(180deg, ${darkerColor} 0%, ${color} 100%)`);
            }
        }

        applyTheme(initialColor);

        const colorPicker = $('.theme-color-picker');
        if (colorPicker.length) {
            colorPicker.val(initialColor);
            colorPicker.on('input change', function() {
                const selectedColor = $(this).val();
                applyTheme(selectedColor);
            });
        }
    });

    // Helper function to adjust color brightness
    function adjustColor(color, amount) {
        const usePound = color[0] === '#';
        color = color.slice(1);

        const num = parseInt(color, 16);
        let r = (num >> 16) + amount;
        let g = ((num >> 8) & 0x00FF) + amount;
        let b = (num & 0x0000FF) + amount;

        r = Math.max(Math.min(255, r), 0);
        g = Math.max(Math.min(255, g), 0);
        b = Math.max(Math.min(255, b), 0);

        return (usePound ? '#' : '') + (r << 16 | g << 8 | b).toString(16).padStart(6, '0');
    }

    // Convert HEX color to [r, g, b]
    function hexToRgb(hex) {
        try {
            hex = hex.replace('#', '');
            if (hex.length === 3) {
                hex = hex.split('').map(h => h + h).join('');
            }
            const bigint = parseInt(hex, 16);
            const r = (bigint >> 16) & 255;
            const g = (bigint >> 8) & 255;
            const b = bigint & 255;
            return [r, g, b];
        } catch (e) {
            return null;
        }
}
</script>

@stack('scripts')
