<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Services/CartService.php';

class CartController extends BaseController
{
    // Afiseaza cosul.
    public static function index(PDO $pdo): void
    {
        self::requireCustomer($pdo);
        $service = new CartService($pdo);

        self::jsonResponse([
            'success' => true,
            'cart' => $service->getCart()
        ]);
    }

    // Adauga un produs in cos.
    public static function store(PDO $pdo): void
    {
        self::requireCustomer($pdo);
        try {
            $data = self::getRequestData();

            $productId = filter_var(
                $data['product_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantity = filter_var(
                $data['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$productId || !$quantity) {
                throw new InvalidArgumentException(
                    'Date incorecte.'
                );
            }

            $service = new CartService($pdo);

            $cart = $service->add($productId, $quantity);

            self::jsonResponse([
                'success' => true,
                'message' => 'Produsul a fost adaugat in cos.',
                'cart' => $cart
            ]);
        } catch (InvalidArgumentException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // Actualizeaza cantitatea.
    public static function update(
        PDO $pdo,
        int $productId
    ): void {
        self::requireCustomer($pdo);
        try {
            $data = self::getRequestData();

            $quantity = filter_var(
                $data['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$quantity) {
                throw new InvalidArgumentException(
                    'Cantitate incorecta.'
                );
            }

            $service = new CartService($pdo);

            $cart = $service->update($productId, $quantity);

            self::jsonResponse([
                'success' => true,
                'message' => 'Cantitatea a fost actualizata.',
                'cart' => $cart
            ]);
        } catch (InvalidArgumentException $e) {

            self::jsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    // Elimina un produs.
    public static function destroy(
        PDO $pdo,
        int $productId
    ): void {
        self::requireCustomer($pdo);
        $service = new CartService($pdo);

        self::jsonResponse([
            'success' => true,
            'message' => 'Produsul a fost eliminat.',
            'cart' => $service->remove($productId)
        ]);
    }

    // Goleste cosul.
    public static function clear(PDO $pdo): void
    {
        self::requireCustomer($pdo);
        $service = new CartService($pdo);

        self::jsonResponse([
            'success' => true,
            'message' => 'Cosul a fost golit.',
            'cart' => $service->clear()
        ]);
    }
}
