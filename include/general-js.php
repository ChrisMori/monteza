<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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

    /**
     * Universal Flatpickr initializer for all date inputs
     */
    function initDatePickers(root) {
        if (typeof window.flatpickr !== 'function') return;
        const scope = root || document;
        scope.querySelectorAll('input[type="date"]').forEach(function (el) {
            if (el._flatpickr) return;
            if (!el.parentElement || !el.parentElement.classList.contains('date-picker-wrap')) {
                const wrap = document.createElement('div');
                wrap.className = 'date-picker-wrap';
                el.parentNode.insertBefore(wrap, el);
                wrap.appendChild(el);

                const icon = document.createElement('i');
                icon.className = 'ph ph-calendar-blank date-picker-icon';
                wrap.appendChild(icon);

                icon.addEventListener('click', function () {
                    if (el._flatpickr) el._flatpickr.open();
                });
            }
            if (!el.getAttribute('placeholder')) {
                el.setAttribute('placeholder', 'Select date');
            }
            el.classList.add('has-date-icon');
            const fp = window.flatpickr(el, {
                dateFormat: 'Y-m-d',
                altInput: true,
                altFormat: 'F j, Y',
                altInputClass: (el.className || 'form-control') + ' has-date-icon',
                allowInput: true,
                disableMobile: true
            });
            if (fp && fp.altInput && !fp.altInput.getAttribute('placeholder')) {
                fp.altInput.setAttribute('placeholder', el.getAttribute('placeholder') || 'Select date');
            }
        });
    }

    window.setDatePickerValue = function (elOrSelector, val) {
        const el = typeof elOrSelector === 'string' ? document.querySelector(elOrSelector) : elOrSelector;
        if (!el) return;
        if (el._flatpickr) {
            if (val) el._flatpickr.setDate(val, false, 'Y-m-d');
            else el._flatpickr.clear();
        } else {
            el.value = val || '';
        }
    };

    /**
     * Universal Crop Year Picker (any <input class="js-crop-year-picker">)
     * Floats on document.body (position: fixed) so it never clips inside modals.
     */
    (function () {
        let popover = null;
        let activeInput = null;
        let pageStart = Math.floor(new Date().getFullYear() / 12) * 12;
        if (pageStart < 2016) pageStart = 2020;

        function ensurePopover() {
            if (popover) return popover;
            popover = document.createElement('div');
            popover.className = 'cy-picker-popover';
            popover.innerHTML =
                '<div class="cy-picker-head">' +
                    '<button type="button" class="cy-picker-nav" data-cy-nav="-12" aria-label="Previous years"><i class="ph ph-caret-left"></i></button>' +
                    '<span class="cy-picker-range"></span>' +
                    '<button type="button" class="cy-picker-nav" data-cy-nav="12" aria-label="Next years"><i class="ph ph-caret-right"></i></button>' +
                '</div>' +
                '<div class="cy-picker-grid"></div>';
            document.body.appendChild(popover);

            popover.addEventListener('click', function (e) {
                e.stopPropagation();
                const navBtn = e.target.closest('[data-cy-nav]');
                if (navBtn) {
                    pageStart += parseInt(navBtn.getAttribute('data-cy-nav'), 10);
                    renderGrid();
                    return;
                }
                const yrBtn = e.target.closest('.cy-year-btn');
                if (yrBtn && activeInput) {
                    const y = parseInt(yrBtn.getAttribute('data-yr'), 10);
                    setCropYearValue(activeInput, y + '-' + (y + 1));
                    closePopover();
                }
            });

            document.addEventListener('click', function (e) {
                if (popover && popover.classList.contains('open')) {
                    if (!popover.contains(e.target) && (!activeInput || !activeInput.parentElement.contains(e.target))) {
                        closePopover();
                    }
                }
            });

            window.addEventListener('resize', closePopover);
            window.addEventListener('scroll', function (e) {
                if (popover && popover.classList.contains('open') && (!popover.contains(e.target))) {
                    closePopover();
                }
            }, true);

            return popover;
        }

        function getSelectedStart(input) {
            if (!input) return null;
            const m = String(input.value || '').match(/^(\d{4})/);
            return m ? parseInt(m[1], 10) : null;
        }

        function renderGrid() {
            if (!popover) return;
            const endYr = pageStart + 11;
            popover.querySelector('.cy-picker-range').textContent = pageStart + ' – ' + endYr;
            const sel = getSelectedStart(activeInput);
            let html = '';
            for (let y = pageStart; y <= endYr; y++) {
                let cls = 'cy-year-btn';
                if (sel === y) cls += ' active';
                else if (sel !== null && y === sel + 1) cls += ' paired';
                html += '<button type="button" class="' + cls + '" data-yr="' + y + '">' + y + '</button>';
            }
            popover.querySelector('.cy-picker-grid').innerHTML = html;
        }

        function positionPopover(input) {
            const pop = ensurePopover();
            pop.classList.add('open');
            const rect = input.getBoundingClientRect();
            const popH = pop.offsetHeight || 200;
            const popW = pop.offsetWidth || 248;
            const spaceBelow = window.innerHeight - rect.bottom;
            const top = (spaceBelow < popH + 12 && rect.top > popH + 12)
                ? (rect.top - popH - 6)
                : (rect.bottom + 6);
            const left = Math.max(8, Math.min(rect.left, window.innerWidth - popW - 8));
            pop.style.top = top + 'px';
            pop.style.left = left + 'px';
        }

        function openPopover(input) {
            activeInput = input;
            const sel = getSelectedStart(input);
            if (sel) pageStart = Math.floor(sel / 12) * 12;
            ensurePopover();
            renderGrid();
            positionPopover(input);
        }

        function closePopover() {
            if (popover) popover.classList.remove('open');
            activeInput = null;
        }

        window.setCropYearValue = function (elOrSelector, val) {
            const el = typeof elOrSelector === 'string' ? document.querySelector(elOrSelector) : elOrSelector;
            if (!el) return;
            const m = String(val || '').match(/^(\d{4})/);
            if (m) {
                const startY = parseInt(m[1], 10);
                el.value = startY + '-' + (startY + 1);
            } else {
                el.value = '';
            }
            el.dispatchEvent(new Event('change', { bubbles: true }));
        };

        window.initCropYearPickers = function (root) {
            const scope = root || document;
            scope.querySelectorAll('input.js-crop-year-picker').forEach(function (el) {
                if (el.dataset.cyInit) return;
                el.dataset.cyInit = '1';
                el.readOnly = true;
                el.style.cursor = 'pointer';
                if (!el.getAttribute('placeholder')) {
                el.setAttribute('placeholder', 'Select date');
            }
            el.classList.add('has-date-icon');

                if (!el.parentElement || !el.parentElement.classList.contains('date-picker-wrap')) {
                    const wrap = document.createElement('div');
                    wrap.className = 'date-picker-wrap';
                    el.parentNode.insertBefore(wrap, el);
                    wrap.appendChild(el);

                    const icon = document.createElement('i');
                    icon.className = 'ph ph-calendar-blank date-picker-icon';
                    wrap.appendChild(icon);

                    icon.addEventListener('click', function (e) {
                        e.stopPropagation();
                        if (activeInput === el && popover && popover.classList.contains('open')) closePopover();
                        else openPopover(el);
                    });
                }

                el.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (activeInput === el && popover && popover.classList.contains('open')) closePopover();
                    else openPopover(el);
                });
            });
        };
    })();

    /**
     * Universal Select2 with Custom "Others" Input + Animated Back Icon Button
     * Usage: <select class="form-select js-select2-others" data-other-name="customField" data-other-placeholder="Enter custom...">
     * Call: initSelect2Others('#mySelect', { dropdownParent: $('#myModal'), placeholder: 'Select...' })
     */
    window.initSelect2Others = function (selectorOrEl, select2Options) {
        if (!window.jQuery || !$.fn || !$.fn.select2) return;
        const $els = $(selectorOrEl);
        $els.each(function () {
            const $sel = $(this);
            const sel  = this;

            // Ensure "__other__" option exists right after the empty placeholder option
            if (!$sel.find('option[value="__other__"]').length) {
                const $first = $sel.find('option').first();
                if ($first.length && $first.val() === '') {
                    $first.after('<option value="__other__">Others</option>');
                } else {
                    $sel.prepend('<option value="__other__">Others</option>');
                }
            }

            // Wrap select in a container if not already wrapped
            let $wrap = $sel.closest('.s2-other-wrap');
            if (!$wrap.length) {
                $sel.wrap('<div class="s2-other-wrap"></div>');
                $wrap = $sel.closest('.s2-other-wrap');
            }

            // Create [Input text] (<) row once
            let $row = $wrap.find('.s2-other-input-row');
            if (!$row.length) {
                const otherName = sel.getAttribute('data-other-name') || (sel.name ? ('custom_' + sel.name) : 'customValue');
                const otherPh   = sel.getAttribute('data-other-placeholder') || 'Enter custom value';
                $row = $(
                    '<div class="s2-other-input-row d-none">' +
                        '<input type="text" class="form-control s2-other-input" name="' + otherName + '" placeholder="' + otherPh + '">' +
                        '<button type="button" class="s2-other-back-btn" title="Back to list" aria-label="Back to list"><i class="ph ph-arrow-left"></i></button>' +
                    '</div>'
                );
                $wrap.append($row);

                $row.find('.s2-other-back-btn').on('click', function () {
                    $row.addClass('d-none');
                    $row.find('.s2-other-input').val('');
                    $wrap.find('.select2-container').removeClass('d-none');
                    $sel.val('').trigger('change.select2');
                });
            }

            if ($sel.hasClass('select2-hidden-accessible')) {
                $sel.select2('destroy');
            }

            const cfg = Object.assign({
                placeholder: 'Select option',
                allowClear: true,
                minimumResultsForSearch: 0,
                width: '100%',
                templateResult: function (state) {
                    if (state.id === '__other__') {
                        return $('<span class="s2-others-opt">Others</span>');
                    }
                    return state.text;
                }
            }, select2Options || {});

            $sel.select2(cfg);

            // Preserve [Input Others] (<) state if already active when re-initialized
            if (!$row.hasClass('d-none')) {
                $wrap.find('.select2-container').addClass('d-none');
            }

            $sel.off('change.s2other select2:select.s2other').on('change.s2other select2:select.s2other', function () {
                if ($sel.val() === '__other__') {
                    $wrap.find('.select2-container').addClass('d-none');
                    $row.removeClass('d-none');
                    $row.find('.s2-other-input').trigger('focus');
                }
            });
        });
    };

    window.setSelect2OthersValue = function (selectorOrEl, value) {
        if (!window.jQuery) return;
        const $sel = $(selectorOrEl);
        if (!$sel.length) return;
        const valStr = value == null ? '' : String(value).trim();
        const $wrap = $sel.closest('.s2-other-wrap');
        const $row  = $wrap.find('.s2-other-input-row');
        const $inp  = $row.find('.s2-other-input');

        if (!valStr) {
            if ($row.length) {
                $row.addClass('d-none');
                $inp.val('');
                $wrap.find('.select2-container').removeClass('d-none');
            }
            $sel.val('').trigger('change.select2');
            return;
        }

        const hasOption = $sel.find('option').toArray().some(function (o) {
            return o.value !== '' && o.value !== '__other__' && o.value === valStr;
        });

        if (hasOption) {
            if ($row.length) {
                $row.addClass('d-none');
                $inp.val('');
                $wrap.find('.select2-container').removeClass('d-none');
            }
            $sel.val(valStr).trigger('change.select2');
        } else if ($row.length) {
            $sel.val('__other__').trigger('change.select2');
            $wrap.find('.select2-container').addClass('d-none');
            $row.removeClass('d-none');
            $inp.val(valStr);
        } else {
            $sel.val(valStr).trigger('change.select2');
        }
    };

    window.resetSelect2Others = function (root) {
        if (!window.jQuery) return;
        const $scope = root ? $(root) : $(document);
        $scope.find('.s2-other-wrap').each(function () {
            const $wrap = $(this);
            $wrap.find('.s2-other-input-row').addClass('d-none');
            $wrap.find('.s2-other-input').val('');
            $wrap.find('.select2-container').removeClass('d-none');
        });
    };

    document.addEventListener('DOMContentLoaded', function () {
        initDatePickers(document);
        if (typeof window.initCropYearPickers === 'function') {
            window.initCropYearPickers(document);
        }
    });
</script>
