<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/CartService.php';

$cartService = new CartService($pdo);
$cart = $cartService->getCart();

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Coș de cumpărături - LaMiCasa</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/cart.js" defer></script>
    <script src="/js/back-to-top.js" defer></script>
</head>

<body class="bg-white text-gray-800">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <main class="mx-auto min-h-96 max-w-[1100px] px-4 py-8 lg:py-12">

        <!-- Breadcrumb -->
        <div class="mb-6 flex flex-wrap items-center gap-2 text-sm text-gray-500">

            <a href="/pages/index.php" class="hover:text-orange-500">
                Acasă
            </a>

            <i class="fa-solid fa-chevron-right text-xs"></i>

            <span>Coș de cumpărături</span>

        </div>

        <h1 class="mb-8 font-condensed text-2xl font-bold uppercase lg:text-3xl">
            Coș de cumpărături
        </h1>

        <!-- Cos gol -->
        <?php if (empty($cart['items'])): ?>

            <div class="rounded-xl border border-gray-200 px-5 py-16 text-center">

                <i class="fa-solid fa-basket-shopping mb-5 text-5xl text-gray-300"></i>

                <h2 class="mb-3 font-condensed text-xl font-semibold">
                    Coșul tău este gol
                </h2>

                <p class="mb-6 text-sm text-gray-500">
                    Adaugă produsele preferate în coșul de cumpărături.
                </p>

                <a href="/pages/catalog.php"
                    class="inline-block rounded-lg bg-[#84b735] px-6 py-3 font-condensed font-semibold text-white hover:bg-green-600">

                    VEZI PRODUSELE

                </a>

            </div>

        <?php else: ?>

            <div class="grid items-start gap-6 lg:grid-cols-[1fr_320px]">

                <!-- Lista produselor -->
                <section>

                    <?php foreach ($cart['items'] as $item): ?>

                        <article
                            data-cart-item
                            data-product-id="<?= (int) $item['id'] ?>"
                            class="mb-4 rounded-xl border border-gray-200 p-4">

                            <div class="flex gap-4">

                                <!-- Imagine produs -->
                                <a href="/pages/product.php?id=<?= (int) $item['id'] ?>"
                                    class="flex h-24 w-20 shrink-0 items-center justify-center sm:w-24">

                                    <?php if ($item['image_path']): ?>

                                        <img
                                            src="<?= htmlspecialchars($item['image_path']) ?>"
                                            alt="<?= htmlspecialchars($item['name']) ?>"
                                            class="h-full w-full object-contain">

                                    <?php else: ?>

                                        <i class="fa-solid fa-box-open text-3xl text-gray-300"></i>

                                    <?php endif; ?>

                                </a>

                                <!-- Informatii produs -->
                                <div class="min-w-0 flex-1">

                                    <a href="/pages/product.php?id=<?= (int) $item['id'] ?>"
                                        class="font-condensed font-semibold hover:text-orange-500">

                                        <?= htmlspecialchars($item['name']) ?>

                                    </a>

                                    <p class="mt-2 text-sm text-gray-500">

                                        <?= number_format($item['price'], 2, '.', '') ?> MDL / buc.

                                    </p>

                                    <?php if ($item['quantity'] > $item['stock']): ?>

                                        <p class="mt-2 text-sm text-red-600">
                                            Stoc insuficient. Modifică cantitatea sau elimină produsul.
                                        </p>

                                    <?php endif; ?>

                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">

                                        <!-- Cantitate -->
                                        <div class="flex h-9 items-center rounded-lg border border-gray-300">

                                            <button
                                                type="button"
                                                data-cart-minus
                                                aria-label="Micșorează cantitatea"
                                                class="h-full w-9 hover:text-orange-500">

                                                <i class="fa-solid fa-minus text-xs"></i>

                                            </button>

                                            <input
                                                type="number"
                                                data-cart-quantity
                                                value="<?= (int) $item['quantity'] ?>"
                                                min="1"
                                                max="<?= (int) $item['stock'] ?>"
                                                readonly
                                                aria-label="Cantitate"
                                                class="w-10 text-center text-sm outline-none">

                                            <button
                                                type="button"
                                                data-cart-plus
                                                aria-label="Mărește cantitatea"
                                                class="h-full w-9 hover:text-orange-500">

                                                <i class="fa-solid fa-plus text-xs"></i>

                                            </button>

                                        </div>

                                        <!-- Total produs -->
                                        <p class="font-semibold text-orange-500">

                                            <?= number_format($item['subtotal'], 2, '.', '') ?> MDL

                                        </p>

                                    </div>

                                </div>

                                <!-- Stergere produs -->
                                <button
                                    type="button"
                                    data-cart-remove
                                    aria-label="Elimină produsul"
                                    class="self-start text-gray-400 hover:text-red-600">

                                    <i class="fa-regular fa-trash-can"></i>

                                </button>

                            </div>

                        </article>

                    <?php endforeach; ?>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">

                        <a href="/pages/catalog.php"
                            class="text-sm font-semibold hover:text-orange-500">

                            <i class="fa-solid fa-arrow-left mr-2"></i>

                            Continuă cumpărăturile

                        </a>

                        <button
                            type="button"
                            id="clear-cart"
                            class="text-sm text-gray-500 hover:text-red-600">

                            <i class="fa-regular fa-trash-can mr-1"></i>

                            Golește coșul

                        </button>

                    </div>

                </section>

                <!-- Rezumat comanda -->
                <aside class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                    <h2 class="mb-5 font-condensed text-xl font-bold uppercase">
                        Total comandă
                    </h2>

                    <div class="mb-4 flex justify-between gap-3 text-sm">

                        <span>Subtotal</span>

                        <span class="font-semibold">
                            <?= number_format($cart['subtotal'], 2, '.', '') ?> MDL
                        </span>

                    </div>

                    <div class="mb-5 flex justify-between gap-3 text-sm">

                        <span>Livrare</span>

                        <span class="font-semibold">

                            <?php if ($cart['delivery'] == 0): ?>

                                Gratuită

                            <?php else: ?>

                                <?= number_format($cart['delivery'], 2, '.', '') ?> MDL

                            <?php endif; ?>

                        </span>

                    </div>

                    <div class="flex justify-between gap-3 border-t border-gray-300 pt-4 font-bold">

                        <span>Total</span>

                        <span class="text-xl text-orange-500">

                            <?= number_format($cart['total'], 2, '.', '') ?> MDL

                        </span>

                    </div>

                    <!-- Livrare gratuita -->
                    <div class="my-5 rounded-lg border border-dashed border-gray-300 bg-white p-3 text-sm">

                        <?php if ($cart['subtotal'] > 399): ?>

                            <p class="text-green-700">

                                <i class="fa-solid fa-truck mr-1"></i>

                                Beneficiezi de livrare gratuită!

                            </p>

                        <?php else: ?>

                            <p>

                                Mai adaugă produse în valoare de

                                <strong>
                                    <?= number_format(399.01 - $cart['subtotal'], 2, '.', '') ?> MDL
                                </strong>

                                pentru livrare gratuită.

                            </p>

                        <?php endif; ?>

                    </div>

                    <!-- Comanda minima -->
                    <?php if ($cart['subtotal'] < 250): ?>

                        <p class="mb-4 text-sm text-red-600">
                            Valoarea minimă a comenzii este de 250 MDL.
                        </p>

                        <button
                            type="button"
                            disabled
                            class="w-full cursor-not-allowed rounded-lg bg-gray-300 px-4 py-3 font-condensed font-semibold text-white">

                            FINALIZEAZĂ COMANDA

                        </button>

                    <?php else: ?>

                        <a href="/pages/checkout.php"
                            class="block w-full rounded-lg bg-[#84b735] px-4 py-3 text-center font-condensed font-semibold text-white hover:bg-green-600">

                            FINALIZEAZĂ COMANDA

                        </a>

                    <?php endif; ?>

                </aside>

            </div>

        <?php endif; ?>

    </main>

    <?php require __DIR__ . '/../components/contacts.php'; ?>
    <?php require __DIR__ . '/../components/footer.php'; ?>
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>