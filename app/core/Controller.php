<?php

class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'admin_main'): void
    {
        extract($data);

        ob_start();
        require APP_PATH . '/modules/' . $view . '.php';
        $content = ob_get_clean();

        require APP_PATH . '/views/layouts/' . $layout . '.php';
    }

    protected function authView(string $view, array $data = []): void
    {
        extract($data);
        require APP_PATH . '/modules/' . $view . '.php';
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . url($url));
        exit;
    }

    protected function runCrudAction(callable $action, string $redirectUrl, string $successMessage): void
    {
        verify_csrf();

        try {
            $action();
            flash('success', $successMessage);
        } catch (Throwable $exception) {
            $message = APP_DEBUG ? $exception->getMessage() : 'Operasi gagal diproses.';
            flash('error', $message);
        }

        $this->redirect($redirectUrl);
    }

    protected function options(string $sql, string $valueKey = 'id', string $labelKey = 'label'): array
    {
        $rows = Database::connection()->query($sql)->fetchAll();
        $options = [];

        foreach ($rows as $row) {
            $options[$row[$valueKey]] = $row[$labelKey];
        }

        return $options;
    }

    protected function json(array $payload, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }
}
