<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../../../app/Services/OrderService.php';

$activePage = 'orders';

$orderService = new OrderService($pdo);
$orders = $orderService->getAllOrders();

// Statuturile comenzilor.
$statuses = [
    'PENDING' => 'In asteptare',
    'CONFIRMED' => 'Confirmata',
    'SHIPPED' => 'Expediata',
    'DELIVERED' => 'Livrata',
    'CANCELLED' => 'Anulata'
];

// Filtram comenzile dupa statut.
$selectedStatus = $_GET['status'] ?? '';

if ($selectedStatus !== '') {
    $orders = array_filter($orders, function ($order) use ($selectedStatus) {
        return $order['status'] === $selectedStatus;
    });
}

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Administrare comenzi - LaMiCasa</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="/css/output.css">
    <script src="/js/account.js" defer></script>
    <script src="/js/admin/orders.js" defer></script>
</head>

<body class="font-sans">

    <!-- Titlul paginii -->
    <section class="bg-gray-100 px-4 py-8 text-center">

        <h1 class="font-condensed text-3xl font-bold">
            PANOU DE ADMINISTRARE
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            <?= htmlspecialchars($admin['name']) ?>
        </p>

    </section>

    <main class="mx-auto flex min-h-screen max-w-275 flex-col gap-7 px-4 py-10 lg:flex-row">

        <?php require __DIR__ . '/../../components/admin-menu.php'; ?>

        <section class="min-w-0 flex-1">

            <h2 class="mb-6 font-condensed text-2xl font-bold">
                Comenzi
            </h2>
            <!-- Filtrare dupa statut -->
            <form method="GET"
                class="mb-6 flex flex-wrap items-end gap-3 rounded-lg border border-gray-200 p-5">

                <div>

                    <label for="status" class="mb-2 block text-sm font-medium">
                        Statutul comenzii
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="rounded-lg border border-gray-300 px-4 py-2">

                        <option value="">Toate comenzile</option>

                        <?php foreach ($statuses as $value => $label): ?>

                            <option
                                value="<?= $value ?>"
                                <?= $selectedStatus === $value ? 'selected' : '' ?>>

                                <?= $label ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-[#84b735] px-5 py-2 text-white">

                    Filtrează

                </button>

                <a href="/pages/admin/orders.php"
                    class="rounded-lg border border-gray-300 px-5 py-2">

                    Resetează

                </a>

            </form>

            <p class="mb-4 text-sm text-gray-500">
                Număr de comenzi: <?= count($orders) ?>
            </p>

            <!-- Tabelul comenzilor -->
            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-3">Nr.</th>
                            <th class="p-3">Client</th>
                            <th class="p-3">Telefon</th>
                            <th class="p-3">Adresă</th>
                            <th class="p-3">Data</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Statut</th>
                            <th class="p-3">Detalii</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($orders as $order): ?>

                            <tr class="border-b border-gray-200 align-top">

                                <td class="p-4 font-semibold">
                                    #<?= $order['id'] ?>
                                </td>

                                <td class="p-4">

                                    <?= htmlspecialchars($order['customer_name']) ?>

                                    <p class="mt-1 text-xs text-gray-500">

                                        <?= $order['user_id'] ? 'Client cu cont' : 'Vizitator' ?>

                                    </p>

                                </td>

                                <td class="whitespace-nowrap p-4">
                                    <?= htmlspecialchars($order['phone']) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($order['address']) ?>
                                </td>

                                <td class="whitespace-nowrap p-4">

                                    <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?>

                                </td>

                                <td class="whitespace-nowrap p-4 font-semibold">

                                    <?= number_format($order['total'], 2, '.', '') ?> MDL

                                <td class="p-3">

                                    <select
                                        data-order-status
                                        data-order-id="<?= $order['id'] ?>"
                                        data-current-status="<?= $order['status'] ?>"
                                        class="rounded border border-gray-300 px-2 py-2 text-sm">

                                        <?php foreach ($statuses as $value => $label): ?>

                                            <option
                                                value="<?= $value ?>"
                                                <?= $order['status'] === $value ? 'selected' : '' ?>>

                                                <?= $label ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </td>

                                <td class="min-w-60 p-4">

                                    <details>

                                        <summary class="cursor-pointer font-medium text-orange-500">
                                            Vezi produsele
                                        </summary>

                                        <div class="mt-3 space-y-3">

                                            <?php foreach ($order['items'] as $item): ?>

                                                <div class="border-b border-gray-200 pb-2">

                                                    <p class="font-medium">
                                                        <?= htmlspecialchars($item['product_name']) ?>
                                                    </p>

                                                    <p class="text-xs text-gray-500">

                                                        <?= $item['quantity'] ?> buc. ×
                                                        <?= number_format($item['price'], 2, '.', '') ?> MDL

                                                    </p>

                                                </div>

                                            <?php endforeach; ?>

                                            <p>
                                                Subtotal:
                                                <?= number_format($order['subtotal'], 2, '.', '') ?> MDL
                                            </p>

                                            <p>
                                                Livrare:
                                                <?= number_format($order['delivery_price'], 2, '.', '') ?> MDL
                                            </p>

                                            <p class="font-bold">
                                                Total:
                                                <?= number_format($order['total'], 2, '.', '') ?> MDL
                                            </p>

                                        </div>

                                    </details>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($orders)): ?>

                            <tr>

                                <td colspan="8" class="p-10 text-center text-gray-500">
                                    Nu există comenzi.
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
            </div>

        </section>

    </main>

</body>

</html>