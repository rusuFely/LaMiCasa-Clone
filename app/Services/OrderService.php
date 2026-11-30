<?php

require_once __DIR__ . '/../Models/Order.php';
require_once __DIR__ . '/CartService.php';

class OrderService
{
    private PDO $pdo;
    private Order $orderModel;
    private CartService $cartService;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->orderModel = new Order($pdo);
        $this->cartService = new CartService($pdo);
    }

    // Plasam comanda.
    public function create(array $data): int
    {
        $name = trim($data['customer_name'] ?? '');
        $phone = trim($data['phone'] ?? '');
        $address = trim($data['address'] ?? '');

        // Validam datele clientului.
        if ($name === '' || $phone === '' || $address === '') {
            throw new InvalidArgumentException(
                'Completeaza toate campurile.'
            );
        }

        if (mb_strlen($name) > 100 || mb_strlen($address) > 255) {
            throw new InvalidArgumentException(
                'Numele sau adresa sunt prea lungi.'
            );
        }

        if (!preg_match('/^\+?[0-9\s-]{8,20}$/', $phone)) {
            throw new InvalidArgumentException(
                'Numarul de telefon este invalid.'
            );
        }

        // Preluam cosul existent.
        $cart = $this->cartService->getCart();

        if (empty($cart['items'])) {
            throw new InvalidArgumentException('Cosul este gol.');
        }

        if ($cart['subtotal'] < 250) {
            throw new InvalidArgumentException(
                'Comanda minima este de 250 MDL.'
            );
        }

        $orderData = [
            'user_id' => $_SESSION['user_id'] ?? null,
            'customer_name' => $name,
            'phone' => $phone,
            'address' => $address,
            'subtotal' => $cart['subtotal'],
            'delivery_price' => $cart['delivery'],
            'total' => $cart['total']
        ];

        $this->pdo->beginTransaction();

        try {

            // Salvam comanda.
            $orderId = $this->orderModel->create($orderData);

            foreach ($cart['items'] as $item) {

                // Verificam si reducem stocul.
                $updated = $this->orderModel->reduceStock(
                    $item['id'],
                    $item['quantity']
                );

                if (!$updated) {
                    throw new InvalidArgumentException(
                        'Stoc insuficient pentru: ' . $item['name']
                    );
                }

                // Salvam produsul in comanda.
                $this->orderModel->addItem($orderId, $item);
            }

            $this->pdo->commit();
        } catch (Exception $e) {

            $this->pdo->rollBack();

            throw $e;
        }

        // Golim cosul doar dupa salvarea comenzii.
        $this->cartService->clear();

        return $orderId;
    }

    // Comenzile clientului.
    public function getUserOrders(int $userId): array
    {
        $orders = $this->orderModel->findByUser($userId);

        foreach ($orders as $key => $order) {
            $orders[$key]['items'] =
                $this->orderModel->getItems($order['id']);
        }

        return $orders;
    }

    // Toate comenzile pentru administrator.
    public function getAllOrders(): array
    {
        $orders = $this->orderModel->findAll();

        foreach ($orders as $key => $order) {
            $orders[$key]['items'] =
                $this->orderModel->getItems($order['id']);
        }

        return $orders;
    }

    // Modificam statutul comenzii.
    public function updateStatus(int $id, string $status): void
    {
        $this->pdo->beginTransaction();

        try {

            $order = $this->orderModel->findById($id);

            if (!$order) {
                throw new InvalidArgumentException(
                    'Comanda nu exista.'
                );
            }

            // Statuturile permise pentru fiecare etapa.
            $allowedStatuses = [
                'PENDING' => ['CONFIRMED', 'CANCELLED'],
                'CONFIRMED' => ['SHIPPED', 'CANCELLED'],
                'SHIPPED' => ['DELIVERED'],
                'DELIVERED' => [],
                'CANCELLED' => []
            ];

            $currentStatus = $order['status'];

            if (!in_array($status, $allowedStatuses[$currentStatus], true)) {
                throw new InvalidArgumentException(
                    'Modificarea statutului nu este permisa.'
                );
            }

            // Daca anulam comanda, restabilim stocul.
            if ($status === 'CANCELLED') {

                $items = $this->orderModel->getItems($id);

                foreach ($items as $item) {

                    if ($item['product_id'] !== null) {

                        $this->orderModel->restoreStock(
                            $item['product_id'],
                            $item['quantity']
                        );
                    }
                }
            }

            $this->orderModel->updateStatus($id, $status);

            $this->pdo->commit();
        } catch (Exception $e) {

            $this->pdo->rollBack();

            throw $e;
        }
    }
}
