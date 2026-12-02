<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    /** Render a page template inside a layout and send it. */
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/site', int $status = 200): void
    {
        http_response_code($status);
        $content = self::make($template, $data);
        echo $layout === null ? $content : self::make($layout, $data + ['content' => $content]);
    }

    /** Render a template to a string. Variables in $data become locals. */
    public static function make(string $__template, array $__data = []): string
    {
        $__file = BASE_PATH . '/app/Views/' . $__template . '.php';
        if (!is_file($__file)) {
            throw new \RuntimeException('View not found: ' . $__template);
        }
        extract($__data, EXTR_SKIP);
        ob_start();
        try {
            include $__file;
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return (string) ob_get_clean();
    }
}
