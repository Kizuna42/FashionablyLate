document.querySelector('[data-errors]')?.focus();

const detail = document.querySelector('textarea#detail');
if (detail) {
    const count = document.querySelector('output[for="detail"]');
    function updateCount() {
        const length = Array.from(detail.value).length;
        count.textContent = length > 120 ? (length - 120) + '文字超過' : length + ' / 120';
        count.classList.toggle('error', length > 120);
    }
    detail.addEventListener('input', updateCount);
    updateCount();
}

const submitOnce = document.querySelector('[data-submit-once]');
if (submitOnce) {
    const button = submitOnce.querySelector('button');
    submitOnce.addEventListener('submit', () => { button.disabled = true; });
    window.addEventListener('pageshow', () => { button.disabled = false; });
}

const filterToggle = document.querySelector('.filter-toggle');
if (filterToggle) {
    const filters = document.getElementById('filters');
    const phone = window.matchMedia('(max-width: 680px)');

    function showFilters(expanded) {
        filterToggle.setAttribute('aria-expanded', String(expanded));
        filters.hidden = !expanded;
    }
    function syncFilters() {
        filterToggle.hidden = !phone.matches;
        showFilters(!phone.matches || Boolean(document.querySelector('[data-errors]')));
    }

    filterToggle.addEventListener('click', () => showFilters(filters.hidden));
    phone.addEventListener('change', syncFilters);
    syncFilters();
}
