<?php
declare(strict_types=1);

namespace App;

class Controller
{
    /**
     * Рендерит view внутрь общего layout.
     *
     * @param string $view  путь относительно views/, без .php (например 'home')
     * @param array  $data  переменные, доступные в шаблоне
     */
    public function render(string $view, array $data = [], string $title = 'Finance Tracker'): void
    {
        $viewsDir = dirname(__DIR__) . '/views/';

        // 1. Рендерим страницу в буфер
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewsDir . $view . '.php';
        $content = ob_get_clean();

        // 2. Вставляем её в layout
        require $viewsDir . 'layouts/main.php';
    }
}