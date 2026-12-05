<?php
/**
 * View Component: Display Content / PDF Viewer (Public View)
 * File: app/Views/materials/components/content.php
 * System: EMU Japan Design System v2.3
 * 
 * @var array $material
 */

$contentType = $material['content_type'] ?? 'text';
$filePath    = trim($material['file_path'] ?? '', '/');
$baseUrl     = rtrim(function_exists('base_url') ? base_url() : (defined('BASE_URL') ? BASE_URL : ''), '/');
$fullPdfUrl  = !empty($filePath) ? $baseUrl . '/' . $filePath : '';
?>

<div class="material-content mb-4">
    <?php if ($contentType === 'pdf' && !empty($fullPdfUrl)): ?>
        <!-- VIEWER PDF MODE BUKU / KOMIK CLEAN SCROLL -->
        <div class="pdf-public-viewer-wrapper border-emu rounded-emu-lg overflow-hidden bg-white mb-4 shadow-emu-sm" id="pdfViewerWrapper">
            
            <!-- Toolbar Minimalis & Responsive Header -->
            <div class="pdf-public-toolbar d-flex align-items-center justify-content-between p-2.5 px-3 px-md-4 bg-white border-bottom fs-xs">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <i class="bi bi-file-earmark-pdf-fill text-emu-red fs-6 flex-shrink-0"></i>
                    <span class="fw-semibold text-dark text-truncate">Modul Pembelajaran PDF</span>
                </div>
                
                <!-- Tombol Fullscreen (Layar Penuh) -->
                <div class="flex-shrink-0 ms-2">
                    <button type="button" 
                            class="btn btn-sm btn-outline-emu-red rounded-pill px-3 py-1.5 extra-small fw-semibold d-inline-flex align-items-center gap-1.5 transition-all" 
                            id="btnPdfFullscreen" 
                            title="Layar Penuh">
                        <i class="bi bi-arrows-angle-expand fs-6 flex-shrink-0"></i>
                        <span class="d-none d-sm-inline lh-1">Layar Penuh</span>
                    </button>
                </div>
            </div>

            <!-- Frame Viewer PDF (Responsive Height across Mobile & Desktop) -->
            <div class="pdf-frame-container position-relative w-100" id="pdfFrameContainer" style="height: 65vh; min-height: 480px; max-height: 800px; background-color: #525659;">
                <object data="<?= htmlspecialchars($fullPdfUrl, ENT_QUOTES, 'UTF-8') ?>#toolbar=0&navpanes=0" type="application/pdf" class="w-100 h-100">
                    <iframe src="<?= htmlspecialchars($fullPdfUrl, ENT_QUOTES, 'UTF-8') ?>#toolbar=0&navpanes=0" class="w-100 h-100 border-0">
                        <div class="p-4 text-center text-white my-auto">
                            <i class="bi bi-exclamation-triangle fs-2 text-warning d-block mb-2"></i>
                            <p class="small mb-3">Peramban Anda tidak mendukung pratinjau PDF langsung.</p>
                            <a href="<?= htmlspecialchars($fullPdfUrl, ENT_QUOTES, 'UTF-8') ?>" download class="btn btn-sm btn-emu-red rounded-pill px-3 py-2 extra-small fw-semibold">
                                <i class="bi bi-download me-1"></i> Unduh File PDF
                            </a>
                        </div>
                    </iframe>
                </object>
            </div>

        </div>

        <!-- Logic JavaScript Fitur Fullscreen Multi-Device -->
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnFullscreen = document.getElementById('btnPdfFullscreen');
            const viewerWrapper = document.getElementById('pdfViewerWrapper');

            if (btnFullscreen && viewerWrapper) {
                btnFullscreen.addEventListener('click', function () {
                    if (!document.fullscreenElement && !document.webkitFullscreenElement) {
                        if (viewerWrapper.requestFullscreen) {
                            viewerWrapper.requestFullscreen();
                        } else if (viewerWrapper.webkitRequestFullscreen) {
                            viewerWrapper.webkitRequestFullscreen();
                        } else if (viewerWrapper.msRequestFullscreen) {
                            viewerWrapper.msRequestFullscreen();
                        }
                    } else {
                        if (document.exitFullscreen) {
                            document.exitFullscreen();
                        } else if (document.webkitExitFullscreen) {
                            document.webkitExitFullscreen();
                        }
                    }
                });

                function updateFullscreenUI() {
                    const isFullscreen = !!(document.fullscreenElement || document.webkitFullscreenElement);
                    if (isFullscreen) {
                        btnFullscreen.innerHTML = '<i class="bi bi-arrows-angle-contract fs-6 flex-shrink-0"></i><span class="d-none d-sm-inline lh-1">Keluar Layar Penuh</span>';
                        viewerWrapper.classList.add('is-fullscreen');
                    } else {
                        btnFullscreen.innerHTML = '<i class="bi bi-arrows-angle-expand fs-6 flex-shrink-0"></i><span class="d-none d-sm-inline lh-1">Layar Penuh</span>';
                        viewerWrapper.classList.remove('is-fullscreen');
                    }
                }

                document.addEventListener('fullscreenchange', updateFullscreenUI);
                document.addEventListener('webkitfullscreenchange', updateFullscreenUI);
            }
        });
        </script>

    <?php else: ?>
        <!-- KONTEN TEKS HTML (EDITOR TINYMCE / WYSIWYG) -->
        <div class="material-body-text text-dark lh-lg py-2">
            <?= $material['content'] ?? '<p class="text-emu-muted fst-italic small">Belum ada konten materi untuk bab ini.</p>' ?>
        </div>
    <?php endif; ?>
</div>