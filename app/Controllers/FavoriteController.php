<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Services/FavoriteService.php';

class FavoriteController extends BaseController
{
    // Afisam lista de favorite.
    public static function index(PDO $pdo): void
    {
        $userId = self::requireClient($pdo);

        $service = new FavoriteService($pdo);
        $favorites = $service->getFavorites($userId);

        self::jsonResponse([
            'success' => true,
            'favorites' => $favorites,
            'count' => count($favorites)
        ]);
    }

    // Adaugam produsul in favorite.
    public static function store(PDO $pdo): void
    {
        $userId = self::requireClient($pdo);

        try {

            $data = self::getRequestData();

            $productId = filter_var(
                $data['product_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$productId) {
                throw new InvalidArgumentException('ID invalid.');
            }

            $service = new FavoriteService($pdo);
            $service->add($userId, $productId);

            self::jsonResponse([
                'success' => true,
                'message' => 'Produs adaugat in favorite.',
                'count' => count($service->getFavorites($userId))
            ], 201);
        } catch (InvalidArgumentException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        } catch (PDOException $e) {

            if (($e->errorInfo[1] ?? null) == 1062) {
                self::jsonResponse([
                    'success' => false,
                    'message' => 'Produsul exista deja in favorite.'
                ], 409);
            }

            self::jsonResponse([
                'success' => false,
                'message' => 'Eroare la adaugarea produsului.'
            ], 500);
        }
    }

    // Eliminam produsul din favorite.
    public static function destroy(PDO $pdo, int $productId): void
    {
        $userId = self::requireClient($pdo);

        $service = new FavoriteService($pdo);
        $service->remove($userId, $productId);

        self::jsonResponse([
            'success' => true,
            'message' => 'Produs eliminat din favorite.',
            'count' => count($service->getFavorites($userId))
        ]);
    }
}
