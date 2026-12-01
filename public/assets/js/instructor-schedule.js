document.addEventListener('DOMContentLoaded', () => {
    const search = document.getElementById('scheduleSearch');
    const type = document.getElementById('ws-type');
    const toggle = document.getElementById('ws-view-toggle');
    const calendar = document.getElementById('ws-calendar-view');
    const list = document.getElementById('ws-list-view');
    const empty = document.getElementById('ws-empty');
    const dialog = document.getElementById('ws-detail');
    if (!search || !type || !toggle || !calendar || !list || !empty || !dialog) return;

    const events = [...document.querySelectorAll('.ws-event[data-search]')];
    function filter() {
        const query = search.value.trim().toLowerCase();
        let visible = 0;
        for (const event of events) {
            const matches = (!type.value || event.dataset.type === type.value)
                && event.dataset.search.toLowerCase().includes(query);
            event.hidden = !matches;
            const row = event.closest('[data-schedule-row]');
            if (row) row.hidden = !matches;
            if (matches && calendar.contains(event)) visible++;
        }
        empty.hidden = visible !== 0;
    }
    search.addEventListener('input', filter);
    type.addEventListener('change', filter);
    toggle.addEventListener('click', () => {
        const showList = list.hidden;
        list.hidden = !showList;
        calendar.hidden = showList;
        toggle.textContent = showList ? 'Calendar view' : 'List view';
        toggle.setAttribute('aria-pressed', String(showList));
    });
    for (const event of events) {
        event.addEventListener('click', () => {
            const item = JSON.parse(event.dataset.detail);
            document.getElementById('ws-detail-title').textContent = item.title;
            document.getElementById('ws-detail-time').textContent = `${item.date} · ${item.time}`;
            document.getElementById('ws-detail-status').textContent = item.status;
            document.getElementById('ws-detail-repeat').textContent = item.repeat || 'Does not repeat';
            document.getElementById('ws-detail-notes').textContent = item.notes || 'No additional notes.';
            dialog.showModal();
        });
    }
    filter();
});
