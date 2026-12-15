/* BuySneak — giao diện & tương tác */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initMobileNav();
        initUserMenu();
        initAlerts();
        initConfirmForms();
        initAutoSubmit();
        initCustomSelects();
        initQuantitySteppers();
        initProductPicker();
        initVariantEditor();
        initImagePreview();
        initCartQuantity();
        initPaymentHint();
    });

    /* ------------------------------------------------------------ */
    function initMobileNav() {
        var toggle = document.querySelector('[data-nav-toggle]');
        var nav = document.getElementById('siteNav');
        if (!toggle || !nav) return;

        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 860 && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ------------------------------------------------------------ */
    function initUserMenu() {
        var menus = document.querySelectorAll('details.user-menu, details.nav-menu');
        if (!menus.length) return;

        document.addEventListener('click', function (event) {
            menus.forEach(function (menu) {
                if (!menu.contains(event.target)) menu.removeAttribute('open');
            });
        });

        // Chỉ mở một dropdown tại một thời điểm.
        menus.forEach(function (menu) {
            menu.addEventListener('toggle', function () {
                if (!menu.open) return;

                menus.forEach(function (other) {
                    if (other !== menu) other.removeAttribute('open');
                });
            });
        });
    }

    /* ------------------------------------------------------------ */
    function initAlerts() {
        document.querySelectorAll('.alert-close').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var alert = btn.closest('.alert');
                if (alert) alert.remove();
            });
        });

        document.querySelectorAll('.alert-success, .alert-info').forEach(function (alert) {
            window.setTimeout(function () {
                alert.classList.add('is-hiding');
                window.setTimeout(function () { alert.remove(); }, 350);
            }, 6000);
        });
    }

    /* ------------------------------------------------------------ */
    function initConfirmForms() {
        var ICON_DEFAULT = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2.4-3 4"/><path d="M12 17h.01"/></svg>';
        var ICON_DANGER = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.3 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.7 3.86a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';

        var modal = null;
        var dialog = null;
        var iconBox = null;
        var messageBox = null;
        var cancelButton = null;
        var okButton = null;

        var pendingForm = null;
        var pendingSubmitter = null;
        var lastFocused = null;
        var previousOverflow = '';

        function isDangerous(form, submitter) {
            var tone = form.getAttribute('data-confirm-tone');
            if (tone === 'danger') return true;
            if (tone === 'default' || tone === 'primary') return false;
            if (!submitter) return false;

            return submitter.classList.contains('btn-danger')
                || submitter.classList.contains('btn-danger-outline')
                || submitter.classList.contains('cart-remove');
        }

        function buildModal() {
            if (modal) return;

            modal = document.createElement('div');
            modal.className = 'modal';
            modal.hidden = true;
            modal.innerHTML = ''
                + '<div class="modal-backdrop" data-confirm-cancel></div>'
                + '<div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="confirmTitle" aria-describedby="confirmMessage">'
                + '  <span class="modal-icon" data-confirm-icon aria-hidden="true"></span>'
                + '  <h2 id="confirmTitle">Xác nhận thao tác</h2>'
                + '  <p class="modal-message" id="confirmMessage"></p>'
                + '  <div class="modal-actions">'
                + '    <button type="button" class="btn btn-ghost" data-confirm-cancel>Hủy</button>'
                + '    <button type="button" class="btn btn-primary" data-confirm-ok>Xác nhận</button>'
                + '  </div>'
                + '</div>';

            document.body.appendChild(modal);

            dialog = modal.querySelector('.modal-dialog');
            iconBox = modal.querySelector('[data-confirm-icon]');
            messageBox = modal.querySelector('.modal-message');
            cancelButton = modal.querySelector('.btn-ghost');
            okButton = modal.querySelector('[data-confirm-ok]');

            modal.querySelectorAll('[data-confirm-cancel]').forEach(function (el) {
                el.addEventListener('click', closeModal);
            });
            okButton.addEventListener('click', submitPending);
            document.addEventListener('keydown', onKeydown);
        }

        function onKeydown(event) {
            if (!modal || modal.hidden) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                closeModal();
                return;
            }

            if (event.key === 'Tab') {
                var index = Array.prototype.indexOf.call([cancelButton, okButton], document.activeElement);

                if (event.shiftKey && (index <= 0)) {
                    event.preventDefault();
                    okButton.focus();
                } else if (!event.shiftKey && (index === -1 || index === 1)) {
                    event.preventDefault();
                    cancelButton.focus();
                }
            }
        }

        function openModal(form, submitter) {
            buildModal();

            pendingForm = form;
            pendingSubmitter = submitter;
            lastFocused = document.activeElement;

            var danger = isDangerous(form, submitter);
            modal.classList.toggle('is-danger', danger);
            iconBox.innerHTML = danger ? ICON_DANGER : ICON_DEFAULT;
            messageBox.textContent = form.getAttribute('data-confirm')
                || 'Bạn có chắc chắn muốn thực hiện thao tác này?';

            var label = submitter && submitter.textContent
                ? submitter.textContent.replace(/\s+/g, ' ').trim()
                : '';
            okButton.textContent = label || 'Xác nhận';
            okButton.className = 'btn ' + (danger ? 'btn-danger' : 'btn-primary');

            previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            modal.hidden = false;

            // Thao tác nguy hiểm mặc định chọn "Hủy" để tránh lỡ tay.
            (danger ? cancelButton : okButton).focus();
        }

        function closeModal() {
            if (!modal || modal.hidden) return;

            modal.hidden = true;
            document.body.style.overflow = previousOverflow;
            pendingForm = null;
            pendingSubmitter = null;

            if (lastFocused && typeof lastFocused.focus === 'function') {
                lastFocused.focus();
            }
        }

        function submitPending() {
            var form = pendingForm;
            var submitter = pendingSubmitter;

            closeModal();
            if (!form) return;

            // Bỏ qua bước hỏi lại khi submit lần hai.
            form.dataset.confirmBypass = '1';

            if (typeof form.requestSubmit === 'function') {
                if (submitter && submitter.form === form) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }
            } else {
                form.submit();
            }
        }

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.confirmBypass === '1') {
                    delete form.dataset.confirmBypass;
                    return;
                }

                event.preventDefault();
                var submitter = event.submitter
                    || form.querySelector('button[type="submit"], input[type="submit"]');
                openModal(form, submitter);
            });
        });
    }

    /* ------------------------------------------------------------ */
    function initAutoSubmit() {
        document.querySelectorAll('[data-autosubmit]').forEach(function (field) {
            field.addEventListener('change', function () {
                if (field.form) field.form.submit();
            });
        });
    }

    /* ------------------------------------------------------------ */
    function initCustomSelects() {
        var CHECK_ICON = '<svg class="select-check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
        var CHEVRON_ICON = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
        var uid = 0;
        var instances = [];

        function enhance(select) {
            if (select.multiple || select.size > 1) return null;

            var root = document.createElement('div');
            root.className = 'select-wrap' + (select.closest('.field') ? ' is-block' : '');
            select.parentNode.insertBefore(root, select);
            root.appendChild(select);
            select.tabIndex = -1;

            var labelEl = select.id
                ? document.querySelector('label[for="' + select.id + '"]')
                : null;

            var trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'select-trigger';
            trigger.setAttribute('role', 'combobox');
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.innerHTML = '<span class="select-value"></span>' + CHEVRON_ICON;
            root.appendChild(trigger);

            if (select.getAttribute('aria-label')) {
                trigger.setAttribute('aria-label', select.getAttribute('aria-label'));
            } else if (labelEl) {
                if (!labelEl.id) labelEl.id = select.id + '-label';
                trigger.setAttribute('aria-labelledby', labelEl.id);
            }

            var menu = document.createElement('div');
            menu.className = 'select-menu';
            menu.hidden = true;
            menu.setAttribute('role', 'listbox');
            menu.id = 'select-menu-' + (++uid);
            trigger.setAttribute('aria-controls', menu.id);
            root.appendChild(menu);

            var valueEl = trigger.querySelector('.select-value');
            var optionEls = [];
            var activeIndex = -1;
            var isOpen = false;

            Array.prototype.forEach.call(select.options, function (option, index) {
                var item = document.createElement('button');
                item.type = 'button';
                item.className = 'select-option';
                item.id = menu.id + '-option-' + index;
                item.setAttribute('role', 'option');
                item.setAttribute('tabindex', '-1');
                item.innerHTML = '<span class="select-option-text"></span>' + CHECK_ICON;
                item.querySelector('.select-option-text').textContent = option.textContent.replace(/\s+/g, ' ').trim();
                item.disabled = option.disabled;
                item.addEventListener('click', function () { choose(index); });
                menu.appendChild(item);
                optionEls.push(item);
            });

            function updateLabel() {
                var option = select.options[select.selectedIndex];
                var text = option ? option.textContent.replace(/\s+/g, ' ').trim() : '';
                valueEl.textContent = text;
                trigger.classList.toggle('is-placeholder', !option || option.value === '');
            }

            function syncMenu() {
                optionEls.forEach(function (item, index) {
                    var option = select.options[index];
                    var selected = index === select.selectedIndex;
                    item.hidden = option.hidden;
                    item.disabled = option.disabled;
                    item.classList.toggle('is-selected', selected);
                    item.setAttribute('aria-selected', selected ? 'true' : 'false');
                });
            }

            function setActive(index) {
                var item = optionEls[index];
                if (!item) return;

                optionEls.forEach(function (el, i) {
                    el.classList.toggle('is-active', i === index);
                });
                activeIndex = index;
                trigger.setAttribute('aria-activedescendant', item.id);

                var top = item.offsetTop;
                var bottom = top + item.offsetHeight;
                if (top < menu.scrollTop) {
                    menu.scrollTop = top - 6;
                } else if (bottom > menu.scrollTop + menu.clientHeight) {
                    menu.scrollTop = bottom - menu.clientHeight + 6;
                }
            }

            function moveActive(step) {
                if (!optionEls.length) return;
                var start = activeIndex < 0 ? select.selectedIndex : activeIndex;
                if (start < 0) start = 0;

                for (var n = 0; n < optionEls.length; n++) {
                    start += step;
                    if (start < 0) start = optionEls.length - 1;
                    if (start >= optionEls.length) start = 0;
                    if (!optionEls[start].disabled && !optionEls[start].hidden) {
                        setActive(start);
                        return;
                    }
                }
            }

            function firstOrLast(step) {
                var start = step > 0 ? -1 : optionEls.length;
                for (var n = 0; n < optionEls.length; n++) {
                    start += step;
                    if (!optionEls[start].disabled && !optionEls[start].hidden) {
                        setActive(start);
                        return;
                    }
                }
            }

            function positionMenu() {
                menu.classList.remove('is-up');
                menu.style.left = '0';
                menu.style.right = 'auto';
                menu.style.minWidth = trigger.getBoundingClientRect().width + 'px';

                var rect = trigger.getBoundingClientRect();
                var menuRect = menu.getBoundingClientRect();

                if (menuRect.right > window.innerWidth - 12) {
                    menu.style.left = 'auto';
                    menu.style.right = '0';
                }
                if (rect.bottom + menuRect.height + 12 > window.innerHeight
                    && rect.top - menuRect.height - 12 > 0) {
                    menu.classList.add('is-up');
                }
            }

            function open() {
                if (isOpen || select.disabled) return;

                syncMenu();
                updateLabel();
                menu.hidden = false;
                isOpen = true;
                root.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                setActive(select.selectedIndex >= 0 ? select.selectedIndex : 0);
                positionMenu();

                if (document.activeElement !== trigger) {
                    trigger.focus({ preventScroll: true });
                }
            }

            function close() {
                if (!isOpen) return;

                isOpen = false;
                menu.hidden = true;
                root.classList.remove('is-open');
                trigger.setAttribute('aria-expanded', 'false');
                trigger.removeAttribute('aria-activedescendant');
            }

            function choose(index) {
                var option = select.options[index];
                if (!option || option.disabled) return;

                close();
                if (index !== select.selectedIndex) {
                    select.selectedIndex = index;
                    updateLabel();
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                }
                trigger.focus({ preventScroll: true });
            }

            trigger.addEventListener('click', function () {
                if (isOpen) {
                    close();
                } else {
                    open();
                }
            });

            // Khi label trỏ tới select (hoặc trình duyệt focus để báo lỗi) thì mở menu.
            select.addEventListener('focus', open);
            select.addEventListener('change', updateLabel);
            select.addEventListener('invalid', open);

            if (labelEl) {
                labelEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    open();
                });
            }

            root.addEventListener('keydown', function (event) {
                var key = event.key;

                if (!isOpen) {
                    if (key === 'Enter' || key === ' ' || key === 'ArrowDown' || key === 'ArrowUp') {
                        event.preventDefault();
                        open();
                        if (key === 'ArrowDown' || key === 'ArrowUp') {
                            moveActive(key === 'ArrowDown' ? 1 : -1);
                        }
                    }
                    return;
                }

                if (key === 'Escape') {
                    event.preventDefault();
                    close();
                    trigger.focus({ preventScroll: true });
                } else if (key === 'Tab') {
                    close();
                } else if (key === 'ArrowDown') {
                    event.preventDefault();
                    moveActive(1);
                } else if (key === 'ArrowUp') {
                    event.preventDefault();
                    moveActive(-1);
                } else if (key === 'Home') {
                    event.preventDefault();
                    firstOrLast(1);
                } else if (key === 'End') {
                    event.preventDefault();
                    firstOrLast(-1);
                } else if (key === 'Enter' || key === ' ') {
                    event.preventDefault();
                    choose(activeIndex);
                }
            });

            updateLabel();

            return {
                root: root,
                close: close,
                owns: function (target) {
                    return root.contains(target) || (!!labelEl && labelEl.contains(target));
                }
            };
        }

        document.querySelectorAll('select').forEach(function (select) {
            var instance = enhance(select);
            if (instance) instances.push(instance);
        });

        if (!instances.length) return;

        document.addEventListener('click', function (event) {
            instances.forEach(function (instance) {
                if (!instance.owns(event.target)) instance.close();
            });
        });

        window.addEventListener('resize', function () {
            instances.forEach(function (instance) { instance.close(); });
        });

        window.addEventListener('scroll', function () {
            instances.forEach(function (instance) { instance.close(); });
        });
    }

    /* ------------------------------------------------------------ */
    function initQuantitySteppers() {
        document.querySelectorAll('[data-qty]').forEach(function (box) {
            var input = box.querySelector('input');
            if (!input) return;

            function maxValue() {
                return Math.max(1, parseInt(box.getAttribute('data-max') || input.max || '99', 10) || 99);
            }

            box.querySelectorAll('button[data-step]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var value = parseInt(input.value, 10) || 1;
                    value += parseInt(btn.getAttribute('data-step'), 10) || 0;
                    value = Math.min(Math.max(1, value), maxValue());
                    input.value = String(value);
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                });
            });

            input.addEventListener('change', function () {
                var value = parseInt(input.value, 10) || 1;
                value = Math.min(Math.max(1, value), maxValue());
                input.value = String(value);
            });
        });
    }

    /* ------------------------------------------------------------ */
    function initProductPicker() {
        var form = document.querySelector('[data-product-picker]');
        if (!form) return;

        var dataEl = form.querySelector('[data-variant-data]');
        var data = {};
        try {
            data = JSON.parse(dataEl ? dataEl.textContent : '{}');
        } catch (error) {
            data = {};
        }

        var colorButtons = Array.prototype.slice.call(form.querySelectorAll('.color-btn'));
        var sizeButtons = Array.prototype.slice.call(form.querySelectorAll('.size-btn'));
        var variantInput = form.querySelector('[data-variant-input]');
        var qtyBox = form.querySelector('[data-qty]');
        var qtyInput = qtyBox ? qtyBox.querySelector('input') : null;
        var addButton = form.querySelector('[data-add-btn]');
        var hint = form.querySelector('[data-stock-hint]');
        var colorLabel = form.querySelector('[data-color-label]');
        var sizeLabel = form.querySelector('[data-size-label]');

        var selectedColor = '';
        var selectedSize = '';
        var variants = {};

        function colorHasStock(color) {
            var map = data[color] || {};
            return Object.keys(map).some(function (size) {
                return Number(map[size].stock) > 0;
            });
        }

        function setHint(text, state) {
            if (!hint) return;
            hint.textContent = text;
            hint.classList.remove('is-ok', 'is-low', 'is-out');
            if (state) hint.classList.add(state);
        }

        function selectSize(size) {
            var variant = variants[String(size)];
            if (!variant || Number(variant.stock) <= 0) return;

            selectedSize = String(size);
            sizeButtons.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.getAttribute('data-size') === selectedSize);
            });
            if (sizeLabel) sizeLabel.textContent = 'Size ' + selectedSize;
            if (variantInput) variantInput.value = String(variant.id);

            var stock = Number(variant.stock);
            if (qtyBox) qtyBox.setAttribute('data-max', String(stock));
            if (qtyInput) {
                qtyInput.max = String(stock);
                if ((parseInt(qtyInput.value, 10) || 1) > stock) qtyInput.value = String(stock);
            }
            if (addButton) addButton.disabled = false;

            if (stock <= 5) {
                setHint('Chỉ còn ' + stock + ' đôi · Size ' + selectedSize, 'is-low');
            } else {
                setHint('Còn ' + stock + ' đôi · Size ' + selectedSize, 'is-ok');
            }
        }

        function updateSizes() {
            variants = data[selectedColor] || {};
            selectedSize = '';
            if (variantInput) variantInput.value = '';
            if (addButton) addButton.disabled = true;
            if (sizeLabel) sizeLabel.textContent = 'Chọn size';
            if (qtyBox) qtyBox.setAttribute('data-max', '1');
            if (qtyInput) {
                qtyInput.max = '1';
                qtyInput.value = '1';
            }

            sizeButtons.forEach(function (btn) {
                var variant = variants[btn.getAttribute('data-size')];
                var available = variant && Number(variant.stock) > 0;
                btn.disabled = !available;
                btn.classList.remove('is-active');
                btn.title = available ? 'Còn ' + variant.stock + ' đôi' : 'Hết hàng';
            });

            var firstAvailable = sizeButtons.filter(function (btn) { return !btn.disabled; })[0];
            if (firstAvailable) {
                selectSize(firstAvailable.getAttribute('data-size'));
            } else {
                setHint('Size này đã hết hàng. Vui lòng chọn màu khác.', 'is-out');
            }
        }

        function selectColor(color) {
            selectedColor = color;
            colorButtons.forEach(function (btn) {
                btn.classList.toggle('is-active', btn.getAttribute('data-color') === color);
            });
            if (colorLabel) colorLabel.textContent = color;
            updateSizes();
        }

        colorButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                selectColor(btn.getAttribute('data-color'));
            });
        });

        sizeButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (btn.disabled) return;
                selectSize(btn.getAttribute('data-size'));
            });
        });

        if (!colorButtons.length) return;

        var initialColor = colorButtons.filter(function (btn) {
            return colorHasStock(btn.getAttribute('data-color'));
        })[0];

        if (initialColor) {
            selectColor(initialColor.getAttribute('data-color'));
        } else {
            selectColor(colorButtons[0].getAttribute('data-color'));
            setHint('Sản phẩm tạm hết hàng.', 'is-out');
        }
    }

    /* ------------------------------------------------------------ */
    function initVariantEditor() {
        var editor = document.querySelector('[data-variant-editor]');
        if (!editor) return;

        var rows = editor.querySelector('[data-variant-rows]');
        var template = editor.querySelector('[data-variant-template]');
        var addButton = editor.querySelector('[data-add-variant]');
        if (!rows) return;

        var nextIndex = parseInt(editor.getAttribute('data-next-index') || '0', 10) || 0;

        function bindRemove(row) {
            var btn = row.querySelector('[data-remove-row]');
            if (!btn) return;
            btn.addEventListener('click', function () {
                row.remove();
            });
        }

        if (rows) {
            Array.prototype.forEach.call(rows.querySelectorAll('tr'), bindRemove);
        }

        if (addButton && template) {
            addButton.addEventListener('click', function () {
                var html = template.innerHTML.replace(/__INDEX__/g, String(nextIndex));
                nextIndex += 1;
                var wrapper = document.createElement('tbody');
                wrapper.innerHTML = html.trim();
                var row = wrapper.firstElementChild;
                if (!row) return;
                rows.appendChild(row);
                bindRemove(row);
                var colorInput = row.querySelector('input[name$="[color]"]');
                if (colorInput) colorInput.focus();
            });
        }
    }

    /* ------------------------------------------------------------ */
    function initImagePreview() {
        var input = document.querySelector('[data-image-url]');
        var preview = document.querySelector('[data-image-preview]');
        if (!input || !preview) return;

        var placeholder = preview.getAttribute('data-placeholder') || '';
        var base = preview.getAttribute('data-base') || '';

        function update() {
            var value = input.value.trim();
            if (value === '') {
                preview.style.backgroundImage = placeholder ? 'url("' + placeholder + '")' : '';
                return;
            }

            // Đường dẫn trong CSDL là tương đối gốc site (images/products/...),
            // nên phải ghép BASE_URL trước khi hiển thị từ trang /admin.
            if (!/^(https?:)?\/\//i.test(value) && !/^data:/i.test(value)) {
                value = base.replace(/\/+$/, '') + '/' + value.replace(/^\/+/, '');
            }

            preview.style.backgroundImage = 'url("' + value.replace(/"/g, '%22') + '")';
        }

        input.addEventListener('input', update);
        input.addEventListener('change', update);
        update();
    }

    /* ------------------------------------------------------------ */
    function initCartQuantity() {
        document.querySelectorAll('[data-cart-qty]').forEach(function (input) {
            input.addEventListener('change', function () {
                var form = input.form;
                if (form && typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                }
            });
        });
    }

    /* ------------------------------------------------------------ */
    function initPaymentHint() {
        var hint = document.querySelector('[data-bank-hint]');
        if (!hint) return;

        var radios = document.querySelectorAll('input[name="payment_method"]');

        function update() {
            var selected = document.querySelector('input[name="payment_method"]:checked');
            hint.hidden = !selected || selected.value !== 'bank_transfer';
        }

        radios.forEach(function (radio) {
            radio.addEventListener('change', update);
        });
        update();
    }
})();
