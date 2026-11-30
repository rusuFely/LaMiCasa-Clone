<?php

class Favorite
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Preluam produsele favorite ale utilizatorului.
    public function findByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT products.*
            FROM products
            INNER JOIN favorites
                ON products.id = favorites.product_id
            WHERE favorites.user_id = ?
            ORDER BY products.id DESC
        ");

        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Adaugam produsul in favorite.
    public function add(int $userId, int $productId): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO favorites (user_id, product_id)
            VALUES (?, ?)
        ");

        $stmt->execute([$userId, $productId]);
    }

    // Eliminam produsul din favorite.
    public function remove(int $userId, int $productId): void
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM favorites
            WHERE user_id = ? AND product_id = ?
        ");

        $stmt->execute([$userId, $productId]);
    }
}
