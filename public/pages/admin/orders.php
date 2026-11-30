<?php

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../../../config/database.php';
require_once __DIR__ . '/../../../app/Services/OrderService.php';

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
</head>

<body class="bg-gray-100 text-gray-800">

    <?php require __DIR__ . '/../../components/admin-menu.php'; ?>

    <main class="mx-auto max-w-[1400px] px-4 py-8">

        <h1 class="mb-6 text-2xl font-bold">
            Comenzi
        </h1>

        <!-- Filtrare dupa statut -->
        <form method="GET"
            class="mb-6 flex flex-wrap items-end gap-3 rounded-xl bg-white p-4">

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
        <div class="overflow-x-auto rounded-xl bg-white">

            <table class="w-full text-left text-sm">

                <thead class="bg-gray-200">

                    <tr>
                        <th class="p-4">Nr.</th>
                        <th class="p-4">Client</th>
                        <th class="p-4">Telefon</th>
                        <th class="p-4">Adresă</th>
                        <th class="p-4">Data</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Statut</th>
                        <th class="p-4">Detalii</th>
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

                            </td>

                            <td class="whitespace-nowrap p-4">

                                <?= $statuses[$order['status']] ?>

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

    </main>

    <script src="/js/account.js"></script>

</body>

</html>