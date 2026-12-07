<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    /**
     * Universal SweetAlert2 helper
     * @param {'success'|'warning'|'danger'|'info'} type
     * @param {string} title
     * @param {string} text
     */
    function showAlert(type, title, text) {
        const configMap = {
            success: { icon: 'success', confirmButtonColor: '#3C865A' },
            warning: { icon: 'warning', confirmButtonColor: '#D97706' },
            danger:  { icon: 'error',   confirmButtonColor: '#DC2626' },
            info:    { icon: 'info',    confirmButtonColor: '#2563EB' }
        };

        const cfg = configMap[type] || configMap.info;

        return Swal.fire({
            icon: cfg.icon,
            title: title || '',
            text: text || '',
            confirmButtonColor: cfg.confirmButtonColor,
            confirmButtonText: 'OK'
        });
    }

    /**
     * Reusable Employee Select2 initializer (reads data-* attributes on <option>)
     * @param {string|HTMLElement|jQuery} selector
     * @param {Object} options
     */
    function initEmployeeSelect2(selector, options) {
        if (!window.jQuery || !$.fn || !$.fn.select2) return;

        const $el = $(selector);
        if (!$el.length) return;

        const empImgBase = '<?php echo WEB_ROOT; ?>assets/images/employee/';

        function esc(str) {
            return $('<div>').text(str == null ? '' : String(str)).html();
        }

        function formatOption(state) {
            if (!state.id || !state.element) return state.text;
            const ds = state.element.dataset || {};
            if (!ds.name) return state.text;

            const avatarHtml = ds.img
                ? '<img src="' + esc(empImgBase + ds.img) + '" class="s2-emp-avatar" alt="">'
                : '<span class="s2-emp-avatar">' + esc(ds.initials || 'EM') + '</span>';

            const posHtml = ds.pos
                ? '<span class="s2-emp-position">' + esc(ds.pos) + '</span>'
                : '';

            return $(
                '<div class="s2-emp-option">' +
                    '<div class="s2-emp-left">' +
                        avatarHtml +
                        '<div>' +
                            '<div class="s2-emp-name">' + esc(ds.name) + '</div>' +
                            '<div class="s2-emp-num">' + esc(ds.num || '') + '</div>' +
                        '</div>' +
                    '</div>' +
                    posHtml +
                '</div>'
            );
        }

        function formatSelection(state) {
            if (!state.id || !state.element) return state.text;
            const ds = state.element.dataset || {};
            if (!ds.name) return state.text;

            const avatarHtml = ds.img
                ? '<img src="' + esc(empImgBase + ds.img) + '" class="s2-emp-selected-avatar" alt="">'
                : '<span class="s2-emp-selected-avatar">' + esc(ds.initials || 'EM') + '</span>';

            return $(
                '<span class="s2-emp-selected">' +
                    avatarHtml +
                    '<span>' + esc(ds.name) + '</span>' +
                    (ds.num ? '<span class="s2-emp-selected-sub">(' + esc(ds.num) + ')</span>' : '') +
                '</span>'
            );
        }

        if ($el.hasClass('select2-hidden-accessible')) {
            $el.select2('destroy');
        }

        const cfg = Object.assign({
            placeholder: 'Select employee',
            allowClear: true,
            minimumResultsForSearch: 0,
            templateResult: formatOption,
            templateSelection: formatSelection,
            width: '100%'
        }, options || {});

        $el.select2(cfg);
    }
</script>
