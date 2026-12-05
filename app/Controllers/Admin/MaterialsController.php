<?php

namespace App\Controllers\Admin;

use App\Models\Admin\MaterialsModel;
use App\Services\SortOrderService;
use App\Constants\ContentStatus;

class MaterialsController extends AdminBaseController
{
    private MaterialsModel $materialsModel;
    private SortOrderService $sortOrderService;

    public function __construct()
    {
        parent::__construct();
        $this->materialsModel   = new MaterialsModel();
        $this->sortOrderService = new SortOrderService();
    }

    /**
     * Mendapatkan Path Absolut Folder Public
     */
    private function getPublicPath(): string
    {
        if (defined('\PUBLIC_PATH')) {
            return rtrim(constant('\PUBLIC_PATH'), '/\\') . '/';
        }
        if (defined('\FCPATH')) {
            return rtrim(constant('\FCPATH'), '/\\') . '/';
        }

        // Fallback absolut ke folder /public/ dari app/Controllers/Admin/
        return dirname(__DIR__, 3) . '/public/';
    }

    public function index(): void
    {
        $allowedDays  = [1, 7, 30, 365];
        $rawDays      = filter_input(INPUT_GET, 'days', FILTER_VALIDATE_INT);
        $selectedDays = in_array($rawDays, $allowedDays, true) ? $rawDays : 30;

        $filters = [
            'search'      => filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW) ?? '',
            'level_id'    => filter_input(INPUT_GET, 'level_id', FILTER_VALIDATE_INT) ?: null,
            'category_id' => filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: null,
            'status'      => filter_input(INPUT_GET, 'status', FILTER_UNSAFE_RAW) ?? '',
            'days'        => $selectedDays,
            'sort'        => filter_input(INPUT_GET, 'sort', FILTER_UNSAFE_RAW) ?? 'desc',
        ];

        $page    = (int) (filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
        $perPage = 10;

        $kpi           = $this->materialsModel->getKpiSummary();
        $paginatedData = $this->materialsModel->getMaterialsPaginated($filters, $page, $perPage);
        $levels        = $this->materialsModel->getAllLevels();
        $categories    = $this->materialsModel->getAllCategories();

        $v = time();
        $this->addStyle("css/admin/materials.css?v={$v}");
        $this->addScript("js/admin/admin.js?v={$v}");
        $this->addScript("js/admin/admin-sidebar.js?v={$v}");
        $this->addScript("js/admin/materials.js?v={$v}");

        $data = [
            'pageTitle'    => 'Manajemen Materi - EMU Japan',
            'activeMenu'   => 'materials',
            'kpi'          => $kpi,
            'materials'    => $paginatedData['data'],
            'pagination'   => [
                'total_rows'   => $paginatedData['total_rows'],
                'current_page' => $paginatedData['current_page'],
                'per_page'     => $paginatedData['per_page'],
                'total_pages'  => $paginatedData['total_pages'],
            ],
            'filters'      => $filters,
            'levels'       => $levels,
            'categories'   => $categories,
            'selectedDays' => $selectedDays,
        ];

        $this->renderAdmin('materials/index', $data);
    }

    public function show(int $id): void
    {
        $material = $this->materialsModel->getMaterialById($id);

        if (!$material) {
            $_SESSION['flash_error'] = 'Materi pembelajaran tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        }

        $v = time();
        $this->addStyle("css/admin/materials.css?v={$v}");
        $this->addScript("js/admin/materials.js?v={$v}");

        $data = [
            'pageTitle'  => 'Preview Materi - ' . htmlspecialchars($material['title'], ENT_QUOTES, 'UTF-8'),
            'activeMenu' => 'materials',
            'material'   => $material,
        ];

        $this->renderAdmin('materials/show', $data);
    }

    public function create(): void
    {
        $v = time();
        $this->addStyle("css/admin/materials.css?v={$v}");
        $this->addScript("js/admin/materials.js?v={$v}");

        $categories = $this->materialsModel->getAllCategories();
        $levels     = $this->materialsModel->getAllLevels();
        $old        = $_SESSION['old_input'] ?? [];
        
        $selectedCatId = !empty($old['category_id']) ? (int)$old['category_id'] : null;

        $scopeMaterials = $selectedCatId ? $this->materialsModel->getMaterialsInScope($selectedCatId) : [];
        $nextSortOrder  = $selectedCatId ? $this->sortOrderService->getNextSortOrder('materials', ['category_id' => $selectedCatId]) : 1;

        $data = [
            'pageTitle'      => 'Tambah Materi Baru - EMU Japan',
            'activeMenu'     => 'materials',
            'categories'     => $categories,
            'levels'         => $levels,
            'material'       => null,
            'scopeMaterials' => $scopeMaterials,
            'nextSortOrder'  => $nextSortOrder,
        ];

        $this->renderAdmin('materials/form', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        }

        $title       = trim($_POST['title'] ?? '');
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $categoryId  = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : 1;
        $rawSlug     = trim($_POST['slug'] ?? '');
        $slug        = !empty($rawSlug) ? $this->slugify($rawSlug) : $this->slugify($title);

        $contentType = $_POST['content_type'] ?? 'text';
        $content     = $_POST['content'] ?? '';

        $statusInput = $_POST['status'] ?? ContentStatus::DRAFT;
        $status      = is_numeric($statusInput) ? (int) $statusInput : ContentStatus::DRAFT;

        if (empty($title)) {
            $_SESSION['flash_error'] = 'Judul materi wajib diisi.';
            $_SESSION['old_input']   = $_POST;
            header('Location: ' . BASE_URL . 'admin/materials/create');
            exit;
        }

        if ($this->materialsModel->isSlugExists($slug)) {
            $_SESSION['flash_error'] = 'Slug materi sudah digunakan.';
            $_SESSION['old_input']   = $_POST;
            header('Location: ' . BASE_URL . 'admin/materials/create');
            exit;
        }

        // --- PENANGANAN UPLOAD FILE PDF ---
        $filePath = null;
        if ($contentType === 'pdf') {
            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath   = $_FILES['pdf_file']['tmp_name'];
                $fileName      = $_FILES['pdf_file']['name'];
                $fileSize      = $_FILES['pdf_file']['size'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if ($fileExtension !== 'pdf') {
                    $_SESSION['flash_error'] = 'Format berkas harus berupa PDF.';
                    $_SESSION['old_input']   = $_POST;
                    header('Location: ' . BASE_URL . 'admin/materials/create');
                    exit;
                }

                if ($fileSize > 20 * 1024 * 1024) { // Batas 20MB
                    $_SESSION['flash_error'] = 'Ukuran berkas PDF melebihi batas 20MB.';
                    $_SESSION['old_input']   = $_POST;
                    header('Location: ' . BASE_URL . 'admin/materials/create');
                    exit;
                }

                $uploadDir = $this->getPublicPath() . 'uploads/materials/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }

                $newFileName = 'material_' . time() . '_' . uniqid() . '.pdf';
                $destPath    = $uploadDir . $newFileName;

                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $filePath = 'uploads/materials/' . $newFileName;
                } else {
                    $_SESSION['flash_error'] = 'Gagal menyimpan berkas PDF ke server.';
                    $_SESSION['old_input']   = $_POST;
                    header('Location: ' . BASE_URL . 'admin/materials/create');
                    exit;
                }
            } else {
                $_SESSION['flash_error'] = 'Silakan pilih berkas PDF yang ingin diunggah.';
                $_SESSION['old_input']   = $_POST;
                header('Location: ' . BASE_URL . 'admin/materials/create');
                exit;
            }
        }

        $postData = [
            'title'        => $title,
            'slug'         => $slug,
            'level_id'     => $levelId,
            'category_id'  => $categoryId,
            'description'  => trim($_POST['description'] ?? ''),
            'content'      => $content,
            'content_type' => $contentType,
            'file_path'    => $filePath,
            'status'       => $status,
        ];

        // 1. Dapatkan posisi urutan terakhir
        $nextOrder = $this->sortOrderService->getNextSortOrder('materials', [
            'category_id' => $categoryId
        ]);

        $postData['sort_order'] = $nextOrder;

        // 2. Simpan record materi ke database
        $newId = $this->materialsModel->insertMaterial($postData);

        if ($newId !== false && $newId > 0) {
            // 3. Pindahkan ke posisi pilihan jika berbeda dari posisi paling bawah
            if ($targetOrder !== $nextOrder) {
                $this->sortOrderService->move('materials', $newId, $targetOrder, [
                    'category_id' => $categoryId
                ]);
            }

            $_SESSION['flash_success'] = 'Materi pembelajaran berhasil ditambahkan.';
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        } else {
            $_SESSION['flash_error'] = 'Gagal menyimpan materi ke database.';
            $_SESSION['old_input']   = $_POST;
            header('Location: ' . BASE_URL . 'admin/materials/create');
            exit;
        }
    }

    public function edit(int $id): void
    {
        $material = $this->materialsModel->getMaterialById($id);

        if (!$material) {
            $_SESSION['flash_error'] = 'Materi pembelajaran tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        }

        $v = time();
        $this->addStyle("css/admin/materials.css?v={$v}");
        $this->addScript("js/admin/materials.js?v={$v}");

        $catId          = $material['category_id'] ? (int) $material['category_id'] : null;
        $scopeMaterials = $this->materialsModel->getMaterialsInScope($catId);

        $data = [
            'pageTitle'      => 'Edit Materi - ' . htmlspecialchars($material['title'], ENT_QUOTES, 'UTF-8'),
            'activeMenu'     => 'materials',
            'categories'     => $this->materialsModel->getAllCategories(),
            'levels'         => $this->materialsModel->getAllLevels(),
            'material'       => $material,
            'scopeMaterials' => $scopeMaterials,
            'nextSortOrder'  => (int) $material['sort_order'],
        ];

        $this->renderAdmin('materials/form', $data);
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        }

        $material = $this->materialsModel->getMaterialById($id);
        if (!$material) {
            $_SESSION['flash_error'] = 'Materi tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        }

        $title       = trim($_POST['title'] ?? '');
        $levelId     = !empty($_POST['level_id']) ? (int) $_POST['level_id'] : null;
        $categoryId  = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
        $targetOrder = !empty($_POST['sort_order']) ? (int) $_POST['sort_order'] : (int) $material['sort_order'];
        $rawSlug     = trim($_POST['slug'] ?? '');
        $slug        = !empty($rawSlug) ? $this->slugify($rawSlug) : $this->slugify($title);

        $contentType = $_POST['content_type'] ?? 'text';
        $content     = $_POST['content'] ?? '';

        $statusInput = $_POST['status'] ?? ContentStatus::DRAFT;
        $status      = is_numeric($statusInput) ? (int) $statusInput : ContentStatus::DRAFT;

        if (empty($title)) {
            $_SESSION['flash_error'] = 'Judul materi tidak boleh kosong.';
            header("Location: " . BASE_URL . "admin/materials/{$id}/edit");
            exit;
        }

        if ($this->materialsModel->isSlugExists($slug, $id)) {
            $_SESSION['flash_error'] = 'Slug materi sudah digunakan oleh materi lain.';
            header("Location: " . BASE_URL . "admin/materials/{$id}/edit");
            exit;
        }

        // --- PENANGANAN UPDATE BERKAS PDF ---
        $filePath = $material['file_path'];
        if ($contentType === 'pdf') {
            if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath   = $_FILES['pdf_file']['tmp_name'];
                $fileName      = $_FILES['pdf_file']['name'];
                $fileSize      = $_FILES['pdf_file']['size'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                if ($fileExtension === 'pdf' && $fileSize <= 20 * 1024 * 1024) {
                    $uploadDir = $this->getPublicPath() . 'uploads/materials/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $newFileName = 'material_' . time() . '_' . uniqid() . '.pdf';
                    $destPath    = $uploadDir . $newFileName;

                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        // Hapus file lama jika ada dan valid
                        if (!empty($material['file_path']) && file_exists($this->getPublicPath() . $material['file_path'])) {
                            @unlink($this->getPublicPath() . $material['file_path']);
                        }
                        $filePath = 'uploads/materials/' . $newFileName;
                    }
                }
            }
        }

        $postData = [
            'title'        => $title,
            'slug'         => $slug,
            'level_id'     => $levelId,
            'category_id'  => $categoryId,
            'description'  => trim($_POST['description'] ?? ''),
            'content'      => $content,
            'content_type' => $contentType,
            'file_path'    => $filePath,
            'status'       => $status,
            'sort_order'   => $targetOrder,
        ];

        $this->materialsModel->updateMaterial($id, $postData);

        $this->sortOrderService->move('materials', $id, $targetOrder, [
            'category_id' => $categoryId
        ]);

        $_SESSION['flash_success'] = 'Materi pembelajaran berhasil diperbarui.';
        header('Location: ' . BASE_URL . 'admin/materials');
        exit;
    }

    public function delete(int $id): void
    {
        $material = $this->materialsModel->getMaterialById($id);

        if (!$material) {
            $_SESSION['flash_error'] = 'Materi pembelajaran tidak ditemukan.';
            header('Location: ' . BASE_URL . 'admin/materials');
            exit;
        }

        // Pembersihan file fisik PDF saat record dihapus
        if (!empty($material['file_path']) && file_exists($this->getPublicPath() . $material['file_path'])) {
            @unlink($this->getPublicPath() . $material['file_path']);
        }

        $deleted = $this->sortOrderService->removeAndReorder('materials', $id, [
            'category_id' => $material['category_id'] ? (int) $material['category_id'] : null
        ]);

        if ($deleted) {
            $_SESSION['flash_success'] = 'Materi pembelajaran berhasil dihapus dan urutan telah dirapikan.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus materi dari database.';
        }

        header('Location: ' . BASE_URL . 'admin/materials');
        exit;
    }

    public function getScopeMaterialsApi(): void
    {
        if (ob_get_length()) ob_clean();

        header('Content-Type: application/json');

        $categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: null;
        $materials  = $this->materialsModel->getMaterialsInScope($categoryId);

        echo json_encode([
            'status'    => 'success',
            'materials' => $materials,
            'total'     => count($materials)
        ]);
        exit;
    }

    private function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-\w]+~', '', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        $text = strtolower($text);

        return empty($text) ? 'materi-' . time() : $text;
    }
}