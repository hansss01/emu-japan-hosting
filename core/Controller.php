<?php

namespace Core;

abstract class Controller
{
    protected array $styles = [];
    protected array $scripts = [];

    /**
     * Tambahkan CSS khusus halaman/modul
     */
    protected function addStyle(string $style): void
    {
        if (!in_array($style, $this->styles)) {
            $this->styles[] = $style;
        }
    }

    protected function addScript(string $script): void
    {
        if (!in_array($script, $this->scripts)) {
            $this->scripts[] = $script;
        }
    }

    /**
     * Helper Instansiasi Model (Mendukung Subfolder / Namespace)
     */
    protected function model(string $modelName): object
    {
        // 1. Normalisasi path
        $normalizedPath = str_replace(['/', '\\\\'], '\\', trim($modelName));
        
        // 2. Format setiap segmen path menjadi Huruf Kapital (PascalCase)
        $segments = explode('\\', $normalizedPath);
        $segments = array_map('ucfirst', $segments);
        $classPath = implode('\\', $segments);

        // 3. Cek dengan Namespace standar
        $namespacedClass = "\\App\\Models\\" . $classPath;
        if (class_exists($namespacedClass)) {
            return new $namespacedClass();
        }

        // 4. Fallback untuk Model Legacy
        $globalClass = end($segments);
        if (class_exists($globalClass)) {
            return new $globalClass();
        }

        // 5. Require manual jika file fisik ada
        $modelFile = ROOT_PATH . '/app/Models/' . str_replace('\\', '/', $classPath) . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            
            if (class_exists($namespacedClass)) {
                return new $namespacedClass();
            }
            if (class_exists($globalClass)) {
                return new $globalClass();
            }
        }

        die("Error MVC: Model class <code>{$namespacedClass}</code> tidak ditemukan di path terkait.");
    }

    /**
     * Render view template dengan layout wrapper
     */
    protected function render(string $template, array $data = [], ?string $layout = null): void
    {
        $data['styles']  = $this->styles;
        $data['scripts'] = $this->scripts;

        extract($data);

        $templateFile = ROOT_PATH . '/app/Views/' . ltrim($template, '/') . '.php';

        if (!file_exists($templateFile)) {
            die("Error Rendering: Template tidak ditemukan di path: <code>{$templateFile}</code>");
        }

        if ($layout === null) {
            $cleanTemplate = ltrim($template, '/');

            if (str_starts_with($cleanTemplate, 'admin/')) {
                $layout = 'admin';
            } elseif (str_starts_with($cleanTemplate, 'auth/')) {
                $layout = 'auth';
            } else {
                $layout = 'app';
            }
        }

        ob_start();
        require $templateFile;
        $content = ob_get_clean();

        $layoutFile = ROOT_PATH . '/app/Views/layouts/' . ltrim($layout, '/') . '.php';

        if (!file_exists($layoutFile)) {
            die("Error Rendering: Layout tidak ditemukan di path: <code>{$layoutFile}</code>");
        }

        require $layoutFile;
    }

    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }

    /**
     * Redirect helper yang aman dari penumpukan URL
     */
    protected function redirect(string $url): void
    {
        if (str_contains($url, '://')) {
            header("Location: " . $url);
            exit;
        }

        $baseUrl  = rtrim(BASE_URL, '/');
        $cleanUrl = ltrim($url, '/');

        header("Location: " . $baseUrl . '/' . $cleanUrl);
        exit;
    }
} // <--- KURUNG PENUTUP KELAS CONTROLLER

// Alias kelas global diletakkan di luar struktur kelas:
class_alias(\Core\Controller::class, 'Controller');