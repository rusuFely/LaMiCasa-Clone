<?php

// Clasa parinte pentru controllere.
class BaseController
{
    // Verifica daca utilizatorul este autentificat.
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

    // Verifica daca utilizatorul este administrator.
    protected static function requireAdmin(PDO $pdo): void
    {
        $userId = self::requireAuth();

        $stmt = $pdo->prepare(
            "SELECT user_type FROM users WHERE id = ? LIMIT 1"
        );

        $stmt->execute([$userId]);

        $user = $stmt->fetch();

        if (!$user || $user['user_type'] !== 'ADMIN') {
            self::jsonResponse([
                'success' => false,
                'message' => 'Admin access required.'
            ], 403);
        }
    }

    // Citeste datele JSON din cerere.
    protected static function getRequestData(): array
    {
        $input = file_get_contents('php://input');
        $data = json_decode($input ?: '', true);

        return is_array($data) ? $data : [];
    }

    // Trimite raspunsul JSON si opreste executia.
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
