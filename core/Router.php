<?php
class Router
{
    public static function dispatch(string $page): void
    {
        $page = preg_replace('#[^a-zA-Z0-9/_]#', '', $page) ?: 'accueil/index';
        [$name, $action] = array_pad(explode('/', $page, 2), 2, 'index');
        $class = ucfirst($name) . 'Controller';
        $file = __DIR__ . '/../app/controllers/' . $class . '.php';
        if (!file_exists($file)) {
            self::notFound('Contrôleur introuvable');
            return;
        }
        require_once $file;
        if (!class_exists($class)) {
            self::notFound('Classe introuvable');
            return;
        }
        $c = new $class();
        if (!method_exists($c, $action)) {
            self::notFound('Action introuvable');
            return;
        }
        $c->$action();
    }
    private static function notFound(string $message): void
    {
        http_response_code(404);
        View::render('erreurs/404', ['message' => $message]);
    }
}
