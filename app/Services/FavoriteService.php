<?php

require_once __DIR__ . '/../Models/Favorite.php';
require_once __DIR__ . '/../Models/Product.php';

class FavoriteService
{
    private Favorite $favoriteModel;
    private Product $productModel;

    public function __construct(PDO $pdo)
    {
        $this->favoriteModel = new Favorite($pdo);
        $this->productModel = new Product($pdo);
    }

    // Preluam lista de favorite.
    public function getFavorites(int $userId): array
    {
        return $this->favoriteModel->findByUser($userId);
    }

    // Adaugam un produs.
    public function add(int $userId, int $productId): void
    {
        if ($productId < 1) {
            throw new InvalidArgumentException('ID invalid.');
        }

        $product = $this->productModel->findById($productId);

        if (!$product) {
            throw new InvalidArgumentException(
                'Produsul nu exista.'
            );
        }

        $this->favoriteModel->add($userId, $productId);
    }

    // Eliminam un produs.
    public function remove(int $userId, int $productId): void
    {
        $this->favoriteModel->remove($userId, $productId);
    }
}
