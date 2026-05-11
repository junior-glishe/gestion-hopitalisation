<?php
class View {
    public static function render(string $vue, array $data = []): void {
        $file = __DIR__ . '/../app/views/' . $vue . '.php';
        if (!file_exists($file)) { http_response_code(404); $file = __DIR__ . '/../app/views/erreurs/404.php'; }
        extract($data, EXTR_SKIP);
        require $file;
    }
}
