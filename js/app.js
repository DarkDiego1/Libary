(function () {
    'use strict';

    /* PDF Dropzone */
    const dropzone = document.getElementById('pdf-dropzone');
    const fileInput = document.getElementById('pdf');
    const fileTitle = document.getElementById('dropzone-title');
    const fileMeta = document.getElementById('dropzone-meta');

    if (dropzone && fileInput && fileTitle && fileMeta) {
        const defaultTitle = fileTitle.textContent;
        const defaultMeta = fileMeta.textContent;

        function updateFileUI(file) {
            if (!file) {
                dropzone.classList.remove('has-file');
                fileTitle.textContent = defaultTitle;
                fileMeta.textContent = defaultMeta;
                return;
            }
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            dropzone.classList.add('has-file');
            fileTitle.textContent = file.name;
            fileMeta.textContent = `${sizeMB} MB`;
        }

        fileInput.addEventListener('change', () => {
            updateFileUI(fileInput.files && fileInput.files[0]);
        });

        ['dragenter', 'dragover'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach((evt) => {
            dropzone.addEventListener(evt, () => {
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            e.preventDefault();
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                updateFileUI(fileInput.files[0]);
            }
        });
    }

    /* Files View Switcher (Lista / Cuadros) & Live Search */
    const listView = document.getElementById('view-list');
    const gridView = document.getElementById('view-grid');
    const viewButtons = Array.from(document.querySelectorAll('[data-view]'));
    const searchInput = document.getElementById('archive-search');
    const countTag = document.getElementById('archive-count');
    const noMatchBox = document.getElementById('archive-no-match');

    if (listView && gridView) {
        const storageKey = 'berk_files_view';
        let currentView = 'list';

        try {
            const saved = localStorage.getItem(storageKey);
            if (saved === 'grid' || saved === 'list') {
                currentView = saved;
            }
        } catch (_) {}

        function applyView(view) {
            currentView = view === 'grid' ? 'grid' : 'list';
            const hasMatches = !noMatchBox || noMatchBox.classList.contains('is-hidden');

            listView.classList.toggle('is-hidden', currentView !== 'list' || !hasMatches);
            gridView.classList.toggle('is-hidden', currentView !== 'grid' || !hasMatches);

            viewButtons.forEach((btn) => {
                const active = btn.getAttribute('data-view') === currentView;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            try {
                localStorage.setItem(storageKey, currentView);
            } catch (_) {}
        }

        viewButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                applyView(btn.getAttribute('data-view'));
            });
        });

        const tableRows = Array.from(listView.querySelectorAll('tbody tr[data-search]'));
        const gridCards = Array.from(gridView.querySelectorAll('.file-card[data-search]'));

        function applySearch() {
            const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
            let visible = 0;

            tableRows.forEach((row) => {
                const hay = row.getAttribute('data-search') || '';
                const match = q === '' || hay.includes(q);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            gridCards.forEach((card) => {
                const hay = card.getAttribute('data-search') || '';
                const match = q === '' || hay.includes(q);
                card.style.display = match ? '' : 'none';
            });

            if (countTag) {
                countTag.textContent = visible === 1 ? '1 archivo' : `${visible} archivos`;
            }

            if (noMatchBox) {
                noMatchBox.classList.toggle('is-hidden', visible > 0);
            }

            listView.classList.toggle('is-hidden', currentView !== 'list' || visible === 0);
            gridView.classList.toggle('is-hidden', currentView !== 'grid' || visible === 0);
        }

        if (searchInput) {
            searchInput.addEventListener('input', applySearch);
        }

        applyView(currentView);
    }
})();
