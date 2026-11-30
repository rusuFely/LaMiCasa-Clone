<?php

class Order
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Cream comanda.
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO orders (
                user_id,
                customer_name,
                phone,
                address,
                subtotal,
                delivery_price,
                total
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['user_id'],
            $data['customer_name'],
            $data['phone'],
            $data['address'],
            $data['subtotal'],
            $data['delivery_price'],
            $data['total']
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Adaugam un produs in comanda.
    public function addItem(int $orderId, array $item): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO order_items (
                order_id,
                product_id,
                product_name,
                price,
                quantity
            )
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $orderId,
            $item['id'],
            $item['name'],
            $item['price'],
            $item['quantity']
        ]);
    }

    // Reducem stocul produsului.
    public function reduceStock(int $productId, int $quantity): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE products
            SET stock = stock - ?
            WHERE id = ? AND stock >= ?
        ");

        $stmt->execute([
            $quantity,
            $productId,
            $quantity
        ]);

        return $stmt->rowCount() > 0;
    }

    // Preluam comenzile unui client.
    public function findByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM orders
            WHERE user_id = ?
            ORDER BY id DESC
        ");

        $stmt->execute([$userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Preluam toate comenzile pentru administrator.
    public function findAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT * FROM orders
            ORDER BY id DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Preluam produsele unei comenzi.
    public function getItems(int $orderId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM order_items
            WHERE order_id = ?
        ");

        $stmt->execute([$orderId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Preluam comanda dupa ID si blocam randul
    // pana la finalizarea tranzactiei.
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
        SELECT * FROM orders
        WHERE id = ?
        FOR UPDATE
    ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Modificam statutul comenzii.
    public function updateStatus(int $id, string $status): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE orders
        SET status = ?
        WHERE id = ?
    ");

        $stmt->execute([$status, $id]);
    }

    // Restabilim stocul produsului.
    public function restoreStock(int $productId, int $quantity): void
    {
        $stmt = $this->pdo->prepare("
        UPDATE products
        SET stock = stock + ?
        WHERE id = ?
    ");

        $stmt->execute([$quantity, $productId]);
    }
}
