<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Models/User.php';
require_once __DIR__ . '/../../app/Services/OrderService.php';

// Verificam autentificarea.
if (!isset($_SESSION['user_id'])) {
    header('Location: /pages/login.php');
    exit;
}

$userModel = new User($pdo);
$user = $userModel->findById($_SESSION['user_id']);

if (!$user) {
    header('Location: /pages/login.php');
    exit;
}

if ($user['user_type'] === 'ADMIN') {
    header('Location: /pages/admin/orders.php');
    exit;
}

$activePage = 'orders';

// Preluam doar comenzile utilizatorului autentificat.
$orderService = new OrderService($pdo);
$orders = $orderService->getUserOrders($user['id']);

$statuses = [
    'PENDING' => 'În așteptare',
    'CONFIRMED' => 'Confirmată',
    'SHIPPED' => 'Expediată',
    'DELIVERED' => 'Livrată',
    'CANCELLED' => 'Anulată'
];

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Comenzile mele - LaMiCasa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/account.js" defer></script>
</head>

<body class="font-sans">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <!-- Titlul paginii -->
    <section class="bg-gray-100 px-4 py-8 text-center">

        <h1 class="font-condensed text-3xl font-bold">
            CONTUL MEU
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            <?= htmlspecialchars($user['name']) ?>
        </p>

    </section>

    <main class="mx-auto flex min-h-96 max-w-275 flex-col gap-7 px-4 py-10 lg:flex-row">

        <?php require __DIR__ . '/../components/account-menu.php'; ?>

        <section class="min-w-0 flex-1">

            <h2 class="mb-6 font-condensed text-2xl font-bold">
                Comenzile mele
            </h2>

            <?php if (empty($orders)): ?>

                <!-- Nu exista comenzi -->
                <div class="rounded-lg border border-gray-200 p-10 text-center">

                    <i class="fa-solid fa-box-open mb-4 text-4xl text-gray-300"></i>

                    <p class="mb-5 text-gray-500">
                        Nu ai plasat încă nicio comandă.
                    </p>

                    <a href="/pages/catalog.php"
                        class="inline-block rounded bg-[#84b735] px-5 py-3 text-sm font-medium text-white hover:bg-lime-700">

                        VEZI PRODUSELE

                    </a>

                </div>

            <?php else: ?>

                <?php foreach ($orders as $order): ?>

                    <article class="mb-5 rounded-lg border border-gray-200">

                        <!-- Informatii generale -->
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-t-lg bg-gray-100 p-4">

                            <div>

                                <h3 class="font-semibold">
                                    Comanda #<?= $order['id'] ?>
                                </h3>

                                <p class="mt-1 text-xs text-gray-500">
                                    <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?>
                                </p>

                            </div>

                            <span class="rounded border border-gray-300 bg-white px-3 py-1 text-sm font-medium">

                                <?= $statuses[$order['status']] ?>

                            </span>

                        </div>

                        <div class="p-4">

                            <!-- Produsele comandate -->
                            <?php foreach ($order['items'] as $item): ?>

                                <div class="flex items-center justify-between gap-4 border-b border-gray-200 py-3">

                                    <div>

                                        <p class="text-sm font-medium">
                                            <?= htmlspecialchars($item['product_name']) ?>
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">

                                            <?= $item['quantity'] ?> buc. ×
                                            <?= number_format($item['price'], 2, '.', '') ?> MDL

                                        </p>

                                    </div>

                                    <p class="whitespace-nowrap text-sm font-semibold">

                                        <?= number_format($item['price'] * $item['quantity'], 2, '.', '') ?> MDL

                                    </p>

                                </div>

                            <?php endforeach; ?>

                            <!-- Date de livrare -->
                            <div class="space-y-2 border-b border-gray-200 py-4 text-sm">

                                <p>
                                    <strong>Destinatar:</strong>
                                    <?= htmlspecialchars($order['customer_name']) ?>
                                </p>

                                <p>
                                    <strong>Telefon:</strong>
                                    <?= htmlspecialchars($order['phone']) ?>
                                </p>

                                <p>
                                    <strong>Adresă:</strong>
                                    <?= htmlspecialchars($order['address']) ?>
                                </p>

                            </div>

                            <!-- Totalul comenzii -->
                            <div class="ml-auto mt-4 max-w-64 space-y-3 text-sm">

                                <div class="flex justify-between">

                                    <span>Subtotal</span>

                                    <span>
                                        <?= number_format($order['subtotal'], 2, '.', '') ?> MDL
                                    </span>

                                </div>

                                <div class="flex justify-between">

                                    <span>Livrare</span>

                                    <span>

                                        <?php if ($order['delivery_price'] == 0): ?>

                                            Gratuită

                                        <?php else: ?>

                                            <?= number_format($order['delivery_price'], 2, '.', '') ?> MDL

                                        <?php endif; ?>

                                    </span>

                                </div>

                                <div class="flex justify-between border-t border-gray-200 pt-3 font-bold">

                                    <span>Total</span>

                                    <span class="text-orange-500">
                                        <?= number_format($order['total'], 2, '.', '') ?> MDL
                                    </span>

                                </div>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php endif; ?>

        </section>

    </main>

    <?php require __DIR__ . '/../components/contacts.php'; ?>
    <?php require __DIR__ . '/../components/footer.php'; ?>
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>