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
                preferredCountries: ['sa','eg','ae','kw','qa','bh'],
                nationalMode: false,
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

<!-- Global Client-side Validation (dynamic across forms) -->
<script>
$(function() {
    // Custom file size validator (in bytes)
    $.validator.addMethod('filesize', function(value, element, maxBytes) {
        if (element.files && element.files.length > 0) {
            return element.files[0].size <= maxBytes;
        }
        return true;
    }, function(params) {
        const mb = Math.round(parseInt(params, 10) / (1024 * 1024));
        return `{{ __('File must be less than :mb MB') }}`.replace(':mb', mb);
    });

    function extensionsFromAccept(accept) {
        if (!accept) return 'jpg|jpeg|png|gif|webp|svg|bmp';
        accept = accept.toLowerCase();
        if (accept.includes('image/*')) {
            return 'jpg|jpeg|png|gif|webp|svg|bmp';
        }
        const map = {
            'image/jpeg': 'jpg|jpeg',
            'image/png': 'png',
            'image/gif': 'gif',
            'image/webp': 'webp',
            'image/svg+xml': 'svg',
            'image/bmp': 'bmp'
        };
        let all = [];
        accept.split(',').forEach(m => {
            m = m.trim();
            if (map[m]) all = all.concat(map[m].split('|'));
            else if (m.startsWith('.')) all.push(m.slice(1));
        });
        return (all.length ? all : ['jpg','jpeg','png','gif','webp','svg']).join('|');
    }

    function buildRules($form) {
        const rules = {};
        $form.find('input, select, textarea').each(function() {
            const $el = $(this);
            const name = $el.attr('name');
            if (!name) return;

            const isRequired = $el.prop('required')
                || $el.attr('aria-required') === 'true'
                || $el.data('required') === true
                || $el.data('required') === 'true';

            const type = ($el.attr('type') || '').toLowerCase();
            const maxlength = $el.attr('maxlength');

            if (type === 'file') {
                const accept = $el.attr('accept');
                const ext = extensionsFromAccept(accept);
                rules[name] = Object.assign({}, rules[name], {
                    extension: ext
                });
                const maxMB = parseInt($el.data('maxSize')); // only enforce if provided
                if (!isNaN(maxMB)) {
                    rules[name].filesize = maxMB * 1024 * 1024;
                }
                if (isRequired) {
                    rules[name].required = true;
                }
            } else {
                if (isRequired) {
                    rules[name] = Object.assign({}, rules[name], { required: true });
                }
                if (maxlength) {
                    rules[name] = Object.assign({}, rules[name], { maxlength: parseInt(maxlength, 10) });
                }
                if (type === 'email') {
                    rules[name] = Object.assign({}, rules[name], { email: true });
                }
            }
        });
        return rules;
    }

    function errorPlacer(error, element) {
        const targetSel = element.data('errorTarget');
        if (targetSel) {
            $(targetSel).html(error);
            return;
        }
        const name = element.attr('name');
        const $form = element.closest('form');
        const $container = $form.find(`[data-error-for="${name}"]`).first();
        if ($container.length) {
            $container.html(error);
            return;
        }
        if (element.attr('type') === 'file') {
            error.appendTo(element.closest('.image-upload-wrapper'));
            return;
        }
        const feedback = element.closest('.col-md-6, .col-12, .form-group').find('.invalid-feedback');
        if (feedback.length) {
            feedback.first().html(error);
        } else {
            error.insertAfter(element);
        }
    }

    $("form.needs-validation, form[data-validate='true']").each(function() {
        const $form = $(this);
        const rules = buildRules($form);
        $form.validate({
            ignore: [], // include hidden (e.g., custom file inputs)
            focusInvalid: false,
            errorElement: 'div',
            errorClass: 'invalid-feedback d-block',
            highlight: function(element) {
                $(element).addClass('is-invalid').removeClass('is-valid');
                if (element.type === 'file') {
                    $(element).closest('.image-upload-wrapper').find('.image-upload-container').addClass('border-danger');
                }
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid').addClass('is-valid');
                if (element.type === 'file') {
                    $(element).closest('.image-upload-wrapper').find('.image-upload-container').removeClass('border-danger');
                }
            },
            errorPlacement: errorPlacer,
            rules: rules,
            messages: {
                required: '{{ __('This field is required') }}',
                maxlength: '{{ __('Must be less than :count characters', ['count' => ':param']) }}',
                email: '{{ __('Please enter a valid email') }}',
                extension: '{{ __('File must be a valid type') }}'
            }
        });
    });
});
</script>

{{-- @stack('scripts') --}}
