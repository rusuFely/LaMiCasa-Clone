<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Services/UserService.php';

// Controller - Controleaza cererile primite, le proceseaza apeland alte motode (din servicii, etc.) si returneaza un ranspuns.

class UserController
{
    public static function register(PDO $pdo): void
    {
        $data = self::getRequestData();

        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        try {
            $userModel = new User($pdo);
            $userService = new UserService($userModel);

            $userId = $userService->register($name, $email, $password);

            self::jsonResponse([
                'success' => true,
                'message' => 'Contul a fost creat cu succes.',
                'user_id' => $userId
            ], 201);
        } catch (PDOException $e) {
            // Eroare la nivelul bazei de date
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Contul nu a putut fi creat. Încercați din nou.'
            ], 500);
        } catch (Exception $e) {
            // Eroare de validare
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public static function login(PDO $pdo): void
    {
        $data = self::getRequestData();

        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        try {
            $userModel = new User($pdo);
            $userService = new UserService($userModel);

            $user = $userService->login($email, $password);

            // Generăm un ID nou pentru sesiune după autentificare.
            session_regenerate_id(true);

            // Salvăm ID-ul utilizatorului autentificat în sesiune.
            $_SESSION["user_id"] = $user["id"];

            self::jsonResponse([
                "success" => true,
                "message" => "Autentificare reușită.",
                "user" => $user
            ]);
        } catch (PDOException $e) {
            // Eroare la nivelul bazei de date
            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Autentificarea nu a putut fi realizată. Încercați din nou.'
            ], 500);
        } catch (Exception $e) {
            // Date de autentificare incorecte
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 401);
        }
    }

    public static function me(PDO $pdo): void
    {
        if (!isset($_SESSION["user_id"])) {
            self::jsonResponse([
                'success' => false,
                'message' => 'Unauthorized.'
            ], 401);
        }

        $userId = (int) $_SESSION["user_id"];

        try {
            $userModel = new User($pdo);
            $userService = new UserService($userModel);

            $user = $userService->getById($userId);

            self::jsonResponse([
                'success' => true,
                'user' => $user
            ]);
        } catch (Exception $e) {
            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 404);
        }
    }

    // Actualizarea profilului
    public static function update(PDO $pdo): void
    {
        // Verificăm autentificarea
        if (!isset($_SESSION['user_id'])) {
            self::jsonResponse([
                'success' => false,
                'message' => 'Trebuie să vă autentificați.'
            ], 401);
        }

        $data = self::getRequestData();

        $userId = (int) $_SESSION['user_id'];

        try {
            $userModel = new User($pdo);
            $userService = new UserService($userModel);

            $userService->update(
                $userId,
                $data['name'] ?? '',
                $data['email'] ?? '',
                $data['phone'] ?? '',
                $data['current_password'] ?? '',
                $data['new_password'] ?? '',
                $data['confirm_password'] ?? ''
            );

            self::jsonResponse([
                'success' => true,
                'message' => 'Modificările au fost salvate cu succes.'
            ]);
        } catch (PDOException $e) {

            error_log($e->getMessage());

            self::jsonResponse([
                'success' => false,
                'message' => 'Modificările nu au putut fi salvate.'
            ], 500);
        } catch (Exception $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax'
            ]);
        }

        session_destroy();

        self::jsonResponse([
            'success' => true,
            'message' => 'Logged out successfully.'
        ]);
    }

    private static function getRequestData(): array
    {

        $input = file_get_contents('php://input');
        if (!$input) {
            return [];
        }
        $data = json_decode($input, true);
        return is_array($data) ? $data : [];
    }

    private static function jsonResponse(
        array $data,
        int $statusCode = 200
    ): void {
        http_response_code($statusCode);

        header('Content-Type: application/json');

        echo json_encode($data);

        exit;
    }
}
