<?php
// core/Controller.php
class Controller
{
    protected function render($view, $data = [], $useLayout = true)
    {
        // Toujours fournir un token CSRF aux vues
        if (!isset($data['csrf_token'])) {
            $data['csrf_token'] = $this->generateCsrfToken();
        }
        extract($data);

        // 🔥 récupérer les flash messages
        $flash = $this->getFlash();

        ob_start();
        $viewFile = __DIR__ . '/../app/views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("Vue non trouvée: " . $viewFile);
        }

        $contenu = ob_get_clean();

        if ($useLayout) {
            require __DIR__ . '/../app/views/layouts/main.php';
        } else {
            echo $contenu;
        }
    }

    protected function redirect($url)
    {
        session_write_close();
        header('Location: index.php?p=' . $url);
        exit();
    }

    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function requireRole($role)
    {
        if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
            $this->redirect('connexion/login');
        }
    }

    protected function generateCsrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function checkCsrf()
    {
        return isset($_POST['_csrf'], $_SESSION['csrf_token']) &&
            hash_equals($_SESSION['csrf_token'], $_POST['_csrf']);
    }

    protected function flash($message, $type = 'success')
    {
        $_SESSION['flash'][] = [
            'type' => $type,
            'message' => $message
        ];
    }

    protected function getFlash()
    {
        $flash = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flash;
    }
}
