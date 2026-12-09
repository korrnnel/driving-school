
import * as bootstrap from 'bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('select[data-searchable]').forEach(function (select) {
        const wrapper = document.createElement('div');
        wrapper.className = 'dropdown position-relative';
        if (select.classList.contains('is-invalid')) {
            wrapper.classList.add('is-invalid');
        }

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'form-select text-start text-truncate';
        if (select.classList.contains('is-invalid')) {
            trigger.classList.add('is-invalid');
        }
        trigger.setAttribute('data-bs-toggle', 'dropdown');
        trigger.setAttribute('aria-expanded', 'false');

        const menu = document.createElement('div');
        menu.className = 'dropdown-menu w-100 p-2 shadow-sm';

        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.className = 'form-control form-control-sm mb-2';
        searchInput.placeholder = 'Szukaj na liście...';

        const listContainer = document.createElement('div');
        listContainer.className = 'overflow-auto';
        listContainer.style.maxHeight = '240px';

        const optionsData = Array.from(select.options).map(function (opt) {
            return {
                value: opt.value,
                text: opt.text.trim(),
            };
        });

        function updateTriggerText() {
            const selectedOption = select.options[select.selectedIndex];
            trigger.textContent = selectedOption ? selectedOption.text.trim() : 'Wybierz...';
        }

        function renderList(filterText) {
            listContainer.innerHTML = '';
            const terms = filterText.trim().toLowerCase().split(/\s+/).filter(Boolean);
            let visibleCount = 0;

            optionsData.forEach(function (item) {
                if (item.value === '' && terms.length > 0) {
                    return;
                }
                const haystack = item.text.toLowerCase();
                const matches = terms.length === 0 || terms.every(function (term) {
                    return haystack.includes(term);
                });

                if (matches) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'dropdown-item rounded py-1 text-wrap';
                    if (item.value === select.value && item.value !== '') {
                        btn.classList.add('active');
                    }
                    btn.textContent = item.text;
                    btn.addEventListener('click', function () {
                        select.value = item.value;
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        updateTriggerText();
                    });
                    listContainer.appendChild(btn);
                    visibleCount++;
                }
            });

            if (visibleCount === 0) {
                const empty = document.createElement('div');
                empty.className = 'dropdown-item-text text-muted small text-center py-2';
                empty.textContent = 'Brak pasujących wyników';
                listContainer.appendChild(empty);
            }
        }

        searchInput.addEventListener('input', function () {
            renderList(this.value);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });

        wrapper.addEventListener('shown.bs.dropdown', function () {
            searchInput.value = '';
            renderList('');
            searchInput.focus();
        });

        menu.appendChild(searchInput);
        menu.appendChild(listContainer);

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);
        wrapper.appendChild(select);

        select.style.position = 'absolute';
        select.style.opacity = '0';
        select.style.pointerEvents = 'none';
        select.style.height = '1px';
        select.style.width = '1px';
        select.style.bottom = '0';
        select.style.left = '0';
        select.tabIndex = -1;

        updateTriggerText();
        renderList('');
    });
});
