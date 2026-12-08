document.addEventListener('DOMContentLoaded', function () {
    // Expand/collapse category details on the index page.
    document.querySelectorAll('[data-op-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var card = button.closest('.op-plan-card');
            var list = card ? card.querySelector('.op-items-list') : null;
            if (!list) return;

            var expanded = button.getAttribute('aria-expanded') === 'true';
            button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            list.classList.toggle('is-collapsed', expanded);
        });
    });

    var form = document.getElementById('outcomePlanForm');
    var container = document.getElementById('outcomeItems');
    var template = document.getElementById('outcomeItemTemplate');
    var addButton = document.getElementById('addOutcomeItem');

    if (!form || !container || !template || !addButton) return;

    function renumberItems() {
        var items = container.querySelectorAll('[data-op-item]');
        items.forEach(function (item, index) {
            var number = item.querySelector('.op-item-number');
            if (number) number.textContent = 'RINCIAN ' + (index + 1);

            item.querySelectorAll('[data-op-name]').forEach(function (field) {
                var name = field.getAttribute('data-op-name');
                field.name = 'items[' + index + '][' + name + ']';
                if (name === 'category_id') field.id = 'category_' + index;
                if (name === 'amount') field.id = 'amount_' + index;
                if (name === 'wallet_id') field.id = 'wallet_' + index;
                if (name === 'alert_percentage') field.id = 'alert_' + index;
            });

            item.querySelectorAll('[data-op-label]').forEach(function (label) {
                var name = label.getAttribute('data-op-label');
                var target = name === 'category' ? 'category_' + index :
                    name === 'amount' ? 'amount_' + index :
                    name === 'wallet_id' ? 'wallet_' + index : 'alert_' + index;
                label.setAttribute('for', target);
            });
        });

        var removeButtons = container.querySelectorAll('[data-op-remove]');
        removeButtons.forEach(function (button) {
            button.disabled = items.length <= 1;
            button.setAttribute('aria-disabled', items.length <= 1 ? 'true' : 'false');
        });
    }

    function selectedCategoryIds(exceptSelect) {
        var ids = [];
        container.querySelectorAll('[data-op-category]').forEach(function (select) {
            if (select !== exceptSelect && select.value) ids.push(select.value);
        });
        return ids;
    }

    function updateCategoryOptions() {
        container.querySelectorAll('[data-op-category]').forEach(function (select) {
            var selectedElsewhere = selectedCategoryIds(select);
            Array.prototype.forEach.call(select.options, function (option) {
                if (!option.value) return;
                option.disabled = selectedElsewhere.indexOf(option.value) !== -1;
            });
        });
    }

    addButton.addEventListener('click', function () {
        var fragment = template.content.cloneNode(true);
        container.appendChild(fragment);
        renumberItems();
        updateCategoryOptions();

        var lastSelect = container.querySelector('[data-op-item]:last-child [data-op-category]');
        if (lastSelect) lastSelect.focus();
    });

    container.addEventListener('click', function (event) {
        var button = event.target.closest('[data-op-remove]');
        if (!button || button.disabled) return;
        var item = button.closest('[data-op-item]');
        if (item) item.remove();
        renumberItems();
        updateCategoryOptions();
    });

    container.addEventListener('change', function (event) {
        if (event.target.matches('[data-op-category]')) updateCategoryOptions();
    });

    form.addEventListener('submit', function (event) {
        var selects = Array.prototype.slice.call(container.querySelectorAll('[data-op-category]'));
        var chosen = selects.map(function (select) { return select.value; }).filter(Boolean);
        var hasDuplicate = chosen.some(function (value, index) { return chosen.indexOf(value) !== index; });

        if (hasDuplicate) {
            event.preventDefault();
            alert('Setiap kategori hanya boleh digunakan satu kali dalam rencana yang sama.');
            var duplicate = selects.find(function (select, index) {
                return select.value && chosen.indexOf(select.value) !== index;
            });
            if (duplicate) duplicate.focus();
        }
    });

    renumberItems();
    updateCategoryOptions();
});
