(function () {
    'use strict';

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

    const modal = document.getElementById('pdf-preview-modal');
    const previewTitle = document.getElementById('preview-title');
    const previewMeta = document.getElementById('preview-meta');
    const previewFrame = document.getElementById('preview-frame');
    const previewDownload = document.getElementById('preview-download');
    const previewOpenTab = document.getElementById('preview-open-tab');
    const previewClose = document.getElementById('preview-close');
    const previewCancel = document.getElementById('preview-cancel');

    if (modal && previewFrame) {
        let lastTrigger = null;

        function openPreview(trigger) {
            const id = trigger.getAttribute('data-id');
            if (!id) return;

            const name = trigger.getAttribute('data-name') || 'Documento PDF';
            const author = trigger.getAttribute('data-author') || '';
            const date = trigger.getAttribute('data-date') || '';

            const encodedId = encodeURIComponent(id);
            const downloadUrl = `download.php?id=${encodedId}`;
            const inlineUrl = `download.php?id=${encodedId}&preview=1`;

            lastTrigger = trigger;
            if (previewTitle) previewTitle.textContent = name;
            if (previewMeta) {
                previewMeta.textContent = [author ? `Subido por ${author}` : '', date].filter(Boolean).join(' · ');
            }
            if (previewDownload) previewDownload.setAttribute('href', downloadUrl);
            if (previewOpenTab) previewOpenTab.setAttribute('href', inlineUrl);

            previewFrame.src = `${inlineUrl}#view=FitH`;
            modal.classList.remove('is-hidden');
            document.body.classList.add('modal-open');

            if (previewClose) previewClose.focus();
        }

        function closePreview() {
            if (modal.classList.contains('is-hidden')) return;
            modal.classList.add('is-hidden');
            document.body.classList.remove('modal-open');
            previewFrame.src = 'about:blank';
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
            }
        }

        document.addEventListener('click', (e) => {
            const trigger = e.target.closest('.js-preview');
            if (trigger) {
                openPreview(trigger);
            }
        });

        if (previewClose) previewClose.addEventListener('click', closePreview);
        if (previewCancel) previewCancel.addEventListener('click', closePreview);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closePreview();
            }
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePreview();
            }
        });
    }
})();
