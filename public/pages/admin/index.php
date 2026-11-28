<?php

require_once __DIR__ . '/auth.php';

$activePage = 'products';

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrare - LaMiCasa</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="/css/output.css">
    <script src="/js/account.js" defer></script>
    <script src="/js/admin/products.js" defer></script>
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

        <!-- Meniu administrator -->
        <?php require __DIR__ . '/../../components/admin-menu.php'; ?>

        <!-- Secțiunea produse -->
        <section class="min-w-0 flex-1">

            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">

                <h2 class="font-condensed text-2xl font-bold">
                    Produse
                </h2>

                <button type="button" id="add-product-btn"
                    class="cursor-pointer rounded bg-[#84b735] px-4 py-2.5 text-sm font-medium text-white hover:bg-lime-700">

                    <i class="fa-solid fa-plus mr-1"></i>
                    Adaugă produs

                </button>

            </div>

            <!-- Mesaje -->
            <p id="products-message" class="mb-4 hidden text-sm"></p>

            <!-- Tabelul produselor -->
            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Produs</th>
                            <th class="p-3">Preț</th>
                            <th class="p-3">Stoc</th>
                            <th class="p-3">Acțiuni</th>
                        </tr>

                    </thead>

                    <tbody id="products-list"></tbody>

                </table>

            </div>

        </section>

    </main>
</body>

</html>