import './bootstrap';

document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;
    if (message && ! window.confirm(message)) event.preventDefault();
});

const directorySearch = document.querySelector('[data-directory-search]');

if (directorySearch) {
    const button = directorySearch.querySelector('button[type="submit"]');
    const readyLabel = button.querySelector('[data-search-ready]');
    const pendingLabel = button.querySelector('[data-search-pending]');
    const status = directorySearch.querySelector('[data-search-status]');

    function showSearchProgress(searching) {
        readyLabel.hidden = searching;
        pendingLabel.hidden = !searching;
        status.textContent = searching ? 'Searching faculty directory.' : '';
    }

    directorySearch.addEventListener('submit', (event) => {
        if (!event.defaultPrevented) showSearchProgress(true);
    });

    window.addEventListener('pageshow', () => showSearchProgress(false));
}
