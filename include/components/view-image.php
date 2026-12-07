<!-- Universal Full-View Image Lightbox -->
<style>
    .img-viewer-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 2000;
        background-color: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
        padding: 24px;
    }

    .img-viewer-overlay.open {
        display: flex;
    }

    .img-viewer-content {
        position: relative;
        max-width: 92vw;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .img-viewer-img {
        max-width: 92vw;
        max-height: 84vh;
        border-radius: 12px;
        object-fit: contain;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }

    .img-viewer-caption {
        margin-top: 10px;
        font-size: 13px;
        color: rgba(255, 255, 255, 0.85);
        text-align: center;
    }

    .img-viewer-close {
        position: fixed;
        top: 18px;
        right: 22px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background-color: rgba(0, 0, 0, 0.6);
        color: #FFFFFF;
        font-size: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }

    .img-viewer-close:hover {
        background-color: #DC2626;
        border-color: #DC2626;
    }

    .js-view-image {
        cursor: zoom-in;
    }
</style>

<div id="universalImageViewer" class="img-viewer-overlay" role="dialog" aria-modal="true" aria-label="Image preview">
    <button type="button" id="imgViewerCloseBtn" class="img-viewer-close" aria-label="Close image preview">
        <i class="ph ph-x"></i>
    </button>
    <div class="img-viewer-content">
        <img id="imgViewerImg" class="img-viewer-img" src="" alt="">
        <div id="imgViewerCaption" class="img-viewer-caption"></div>
    </div>
</div>

<script>
    (function () {
        const overlay = document.getElementById('universalImageViewer');
        const imgEl   = document.getElementById('imgViewerImg');
        const capEl   = document.getElementById('imgViewerCaption');
        const closeBtn = document.getElementById('imgViewerCloseBtn');

        function openImageViewer(src, caption) {
            if (!src) return;
            imgEl.src = src;
            imgEl.alt = caption || 'Image Preview';
            capEl.textContent = caption || '';
            overlay.classList.add('open');
        }

        function closeImageViewer() {
            overlay.classList.remove('open');
            imgEl.src = '';
        }

        window.openImageViewer = openImageViewer;

        document.addEventListener('click', function (e) {
            const target = e.target.closest('.js-view-image');
            if (target) {
                const src = target.getAttribute('data-fullsrc') || target.getAttribute('src');
                const cap = target.getAttribute('data-caption') || target.getAttribute('alt') || '';
                openImageViewer(src, cap);
            }
        });

        closeBtn.addEventListener('click', closeImageViewer);
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) closeImageViewer();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && overlay.classList.contains('open')) {
                closeImageViewer();
            }
        });
    })();
</script>
