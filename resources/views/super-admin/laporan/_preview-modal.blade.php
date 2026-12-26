<style>
    .lap-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 23, 42, 0.65);
        align-items: center;
        justify-content: center;
        padding: 16px;
    }
    .lap-modal-backdrop.is-open {
        display: flex;
    }
    .lap-modal {
        width: min(1280px, 96vw);
        height: 90vh;
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
    }
    .lap-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 18px;
        background: #0f172a;
        color: #ffffff;
        flex-wrap: wrap;
    }
    .lap-modal-title {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }
    .lap-modal-btns {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .lap-modal-btns a,
    .lap-modal-btns button {
        padding: 7px 13px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff;
    }
    .lap-modal-btns a.dl-pdf { background: #dc2626; border-color: #dc2626; }
    .lap-modal-btns a.dl-excel { background: #16a34a; border-color: #16a34a; }
    .lap-modal-body {
        position: relative;
        flex: 1;
        background: #e2e8f0;
    }
    .lap-modal-loading {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(241, 245, 249, 0.9);
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        z-index: 2;
    }
    .lap-modal-frame {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        background: #ffffff;
    }
</style>

<div id="lapPreviewModal" class="lap-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="lapPreviewTitle">
    <div class="lap-modal">
        <div class="lap-modal-head">
            <h3 id="lapPreviewTitle" class="lap-modal-title">Preview</h3>
            <div class="lap-modal-btns">
                <a id="lapPreviewDownload" href="#" class="dl-pdf">⬇️ Unduh</a>
                <a id="lapPreviewNewTab" href="#" target="_blank" rel="noopener">↗️ Buka Tab Baru</a>
                <button type="button" id="lapPreviewClose">✕ Tutup</button>
            </div>
        </div>
        <div class="lap-modal-body">
            <div id="lapPreviewLoading" class="lap-modal-loading">Memuat pratinjau, mohon tunggu...</div>
            <iframe id="lapPreviewFrame" class="lap-modal-frame" title="Pratinjau Laporan"></iframe>
        </div>
    </div>
</div>

<script>
(function () {
    const modal   = document.getElementById('lapPreviewModal');
    const title   = document.getElementById('lapPreviewTitle');
    const dlBtn   = document.getElementById('lapPreviewDownload');
    const tabBtn  = document.getElementById('lapPreviewNewTab');
    const closeBtn = document.getElementById('lapPreviewClose');
    const loading = document.getElementById('lapPreviewLoading');
    const frame   = document.getElementById('lapPreviewFrame');

    window.bukaPreviewLaporan = function (previewUrl, downloadUrl, judul, tipe) {
        const isExcel = tipe === 'excel';
        title.textContent = (isExcel ? '📊 Preview Excel — ' : '📄 Preview PDF — ') + judul;
        dlBtn.href = downloadUrl;
        dlBtn.textContent = isExcel ? '⬇️ Unduh Excel (.xlsx)' : '⬇️ Unduh PDF';
        dlBtn.className = isExcel ? 'dl-excel' : 'dl-pdf';
        tabBtn.href = previewUrl;
        loading.style.display = 'flex';
        frame.src = previewUrl;
        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    };

    function tutup() {
        modal.classList.remove('is-open');
        frame.src = 'about:blank';
        document.body.style.overflow = '';
    }

    frame.addEventListener('load', function () {
        loading.style.display = 'none';
    });
    closeBtn.addEventListener('click', tutup);
    modal.addEventListener('click', function (e) {
        if (e.target === modal) tutup();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) tutup();
    });

    document.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-preview-url]');
        if (!btn) return;
        e.preventDefault();
        window.bukaPreviewLaporan(
            btn.getAttribute('data-preview-url'),
            btn.getAttribute('data-download-url'),
            btn.getAttribute('data-preview-title') || 'Laporan',
            btn.getAttribute('data-preview-type') || 'pdf'
        );
    });
})();
</script>
