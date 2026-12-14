/* BuySneak — giao diện & tương tác */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        initMobileNav();
        initUserMenu();
        initAlerts();
        initConfirmForms();
        initAutoSubmit();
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
        var menus = document.querySelectorAll('details.user-menu');
        if (!menus.length) return;

        document.addEventListener('click', function (event) {
            menus.forEach(function (menu) {
                if (!menu.contains(event.target)) menu.removeAttribute('open');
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
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm(form.getAttribute('data-confirm'))) {
                    event.preventDefault();
                }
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
