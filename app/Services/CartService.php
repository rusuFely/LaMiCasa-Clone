<?php

require_once __DIR__ . '/../Models/Product.php';

class CartService
{
    private Product $productModel;

    public function __construct(PDO $pdo)
    {
        $this->productModel = new Product($pdo);

        // Initializam cosul daca nu exista.
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    // Returneaza produsele din cos si totalurile.
    public function getCart(): array
    {
        $items = [];
        $subtotal = 0;
        $count = 0;

        foreach ($_SESSION['cart'] as $productId => $quantity) {

            $product = $this->productModel->findById($productId);

            // Eliminam produsul daca nu mai exista.
            if (!$product) {
                unset($_SESSION['cart'][$productId]);
                continue;
            }

            // Folosim pretul redus daca acesta exista.
            $price = (float) $product['price'];

            if (
                $product['sale_price'] !== null
                && $product['sale_price'] < $price
            ) {
                $price = (float) $product['sale_price'];
            }

            $productTotal = round($price * $quantity, 2);

            $items[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'image_path' => $product['image_path'],
                'price' => $price,
                'stock' => (int) $product['stock'],
                'quantity' => $quantity,
                'subtotal' => $productTotal
            ];

            $subtotal += $productTotal;
            $count += $quantity;
        }

        $subtotal = round($subtotal, 2);

        // Calculam costul livrarii.
        $delivery = 0;

        if ($subtotal > 0 && $subtotal <= 399) {
            $delivery = 40;
        }

        return [
            'items' => $items,
            'count' => $count,
            'subtotal' => $subtotal,
            'delivery' => $delivery,
            'total' => round($subtotal + $delivery, 2)
        ];
    }

    // Adauga un produs in cos.
    public function add(int $productId, int $quantity): array
    {
        if ($productId < 1 || $quantity < 1) {
            throw new InvalidArgumentException(
                'Datele produsului sunt incorecte.'
            );
        }

        $product = $this->productModel->findById($productId);

        if (!$product) {
            throw new InvalidArgumentException(
                'Produsul nu exista.'
            );
        }

        // Verificam cantitatea deja existenta in cos.
        $currentQuantity = $_SESSION['cart'][$productId] ?? 0;

        $newQuantity = $currentQuantity + $quantity;

        if ($newQuantity > $product['stock']) {
            throw new InvalidArgumentException(
                'Stoc insuficient.'
            );
        }

        $_SESSION['cart'][$productId] = $newQuantity;

        return $this->getCart();
    }

    // Actualizeaza cantitatea unui produs din cos.
    public function update(int $productId, int $quantity): array
    {
        if (!isset($_SESSION['cart'][$productId])) {
            throw new InvalidArgumentException(
                'Produsul nu exista in cos.'
            );
        }

        if ($quantity < 1) {
            throw new InvalidArgumentException(
                'Cantitatea trebuie sa fie cel putin 1.'
            );
        }

        $product = $this->productModel->findById($productId);

        if (!$product) {
            throw new InvalidArgumentException(
                'Produsul nu exista.'
            );
        }

        if ($quantity > $product['stock']) {
            throw new InvalidArgumentException(
                'Stoc insuficient.'
            );
        }

        $_SESSION['cart'][$productId] = $quantity;

        return $this->getCart();
    }

    // Elimina un produs din cos.
    public function remove(int $productId): array
    {
        unset($_SESSION['cart'][$productId]);

        return $this->getCart();
    }

    // Goleste cosul.
    public function clear(): array
    {
        $_SESSION['cart'] = [];

        return $this->getCart();
    }
}
