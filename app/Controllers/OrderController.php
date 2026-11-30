<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Services/OrderService.php';

class OrderController extends BaseController
{
    // Plasarea comenzii.
    public static function store(PDO $pdo): void
    {
        try {

            $data = self::getRequestData();

            $service = new OrderService($pdo);
            $orderId = $service->create($data);

            self::jsonResponse([
                'success' => true,
                'message' => 'Comanda a fost plasata cu succes.',
                'order_id' => $orderId
            ], 201);
        } catch (InvalidArgumentException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => 'Eroare la salvarea comenzii.'
            ], 500);
        }
    }

    // Comenzile clientului autentificat.
    public static function me(PDO $pdo): void
    {
        $userId = $_SESSION['user_id'] ?? null;

        if (!$userId) {
            self::jsonResponse([
                'success' => false,
                'message' => 'Authentication required.'
            ], 401);
        }

        $service = new OrderService($pdo);

        self::jsonResponse([
            'success' => true,
            'orders' => $service->getUserOrders($userId)
        ]);
    }

    // Toate comenzile pentru administrator.
    public static function index(PDO $pdo): void
    {
        self::requireAdmin($pdo);

        $service = new OrderService($pdo);

        self::jsonResponse([
            'success' => true,
            'orders' => $service->getAllOrders()
        ]);
    }
}
