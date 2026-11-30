<?php

class BaseController
{
    // Verificam daca utilizatorul este autentificat.
    protected static function requireAuth(): int
    {
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            self::jsonResponse([
                'success' => false,
                'message' => 'Authentication required.'
            ], 401);
        }

        return (int) $userId;
    }

    // Verificam daca utilizatorul este administrator.
    protected static function requireAdmin(PDO $pdo): void
    {
        $userId = self::requireAuth();

        $stmt = $pdo->prepare(
            "SELECT user_type FROM users WHERE id = ?"
        );

        $stmt->execute([$userId]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || $user['user_type'] !== 'ADMIN') {
            self::jsonResponse([
                'success' => false,
                'message' => 'Admin access required.'
            ], 403);
        }
    }

    // Verificam daca utilizatorul este client.
    protected static function requireClient(PDO $pdo): int
    {
        $userId = self::requireAuth();

        $stmt = $pdo->prepare(
            "SELECT user_type FROM users WHERE id = ?"
        );

        $stmt->execute([$userId]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || $user['user_type'] !== 'CLIENT') {
            self::jsonResponse([
                'success' => false,
                'message' => 'Client access required.'
            ], 403);
        }

        return $userId;
    }

    // Permitem accesul vizitatorilor si clientilor.
    protected static function requireCustomer(PDO $pdo): void
    {
        if (isset($_SESSION['user_id'])) {
            self::requireClient($pdo);
        }
    }

    // Preluam datele JSON din cerere.
    protected static function getRequestData(): array
    {
        $input = file_get_contents('php://input');

        $data = json_decode($input ?: '', true);

        return is_array($data) ? $data : [];
    }

    // Trimitem raspunsul JSON.
    protected static function jsonResponse(
        array $data,
        int $statusCode = 200
    ): void {
        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($data);

        exit;
    }
}
