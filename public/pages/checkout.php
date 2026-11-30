<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/CartService.php';
require_once __DIR__ . '/../../app/Models/User.php';

$cartService = new CartService($pdo);
$cart = $cartService->getCart();

// Verificam daca putem plasa comanda.
if (empty($cart['items']) || $cart['subtotal'] < 250) {
    header('Location: /pages/cart.php');
    exit;
}

// Verificam stocul produselor.
foreach ($cart['items'] as $item) {
    if ($item['quantity'] > $item['stock']) {
        header('Location: /pages/cart.php');
        exit;
    }
}

// Datele clientului.
$user = [];

if (isset($_SESSION['user_id'])) {
    $userModel = new User($pdo);
    $user = $userModel->findById($_SESSION['user_id']) ?? [];
}

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Finalizare comandă - LaMiCasa</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/checkout.js" defer></script>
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

            <a href="/pages/cart.php" class="hover:text-orange-500">
                Coș de cumpărături
            </a>

            <i class="fa-solid fa-chevron-right text-xs"></i>

            <span>Finalizare comandă</span>

        </div>

        <h1 class="mb-8 font-condensed text-2xl font-bold uppercase lg:text-3xl">
            Finalizare comandă
        </h1>

        <div id="checkout-content"
            class="grid items-start gap-6 lg:grid-cols-[1fr_380px]">

            <!-- Datele clientului -->
            <section class="rounded-xl border border-gray-200 p-5">

                <h2 class="mb-6 font-condensed text-xl font-bold">
                    Date de livrare
                </h2>

                <?php if (!isset($_SESSION['user_id'])): ?>

                    <p class="mb-6 rounded-lg bg-gray-100 p-3 text-sm">

                        Ai deja un cont?

                        <a href="/pages/login.php"
                            class="font-semibold text-orange-500">
                            Autentifică-te
                        </a>

                    </p>

                <?php endif; ?>

                <form id="checkout-form" class="space-y-5">

                    <!-- Nume -->
                    <div>

                        <label for="customer-name"
                            class="mb-2 block text-sm font-medium">

                            Nume și prenume *

                        </label>

                        <input
                            type="text"
                            id="customer-name"
                            name="customer_name"
                            value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                            maxlength="100"
                            autocomplete="name"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500">

                    </div>

                    <!-- Telefon -->
                    <div>

                        <label for="phone"
                            class="mb-2 block text-sm font-medium">

                            Număr de telefon *

                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                            maxlength="20"
                            autocomplete="tel"
                            placeholder="+373"
                            required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500">

                    </div>

                    <!-- Adresa -->
                    <div>

                        <label for="address"
                            class="mb-2 block text-sm font-medium">

                            Adresa de livrare *

                        </label>

                        <textarea
                            id="address"
                            name="address"
                            rows="3"
                            maxlength="255"
                            autocomplete="street-address"
                            placeholder="Localitatea, strada, numărul casei, apartamentul"
                            required
                            class="w-full resize-none rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-orange-500"></textarea>

                    </div>

                    <p id="checkout-message"
                        role="alert"
                        class="hidden text-sm text-red-600">
                    </p>

                    <button
                        type="submit"
                        id="submit-order"
                        class="w-full rounded-lg bg-[#84b735] px-5 py-3 font-condensed font-semibold text-white hover:bg-green-600 disabled:opacity-50">

                        PLASEAZĂ COMANDA

                    </button>

                </form>

            </section>

            <!-- Rezumatul comenzii -->
            <aside class="rounded-xl border border-gray-200 bg-gray-50 p-5">

                <h2 class="mb-5 font-condensed text-xl font-bold">
                    Comanda ta
                </h2>

                <?php foreach ($cart['items'] as $item): ?>

                    <div class="mb-4 flex items-center gap-3 border-b border-gray-200 pb-4">

                        <?php if ($item['image_path']): ?>

                            <img
                                src="<?= htmlspecialchars($item['image_path']) ?>"
                                alt="<?= htmlspecialchars($item['name']) ?>"
                                class="h-16 w-14 shrink-0 object-contain">

                        <?php endif; ?>

                        <div class="flex-1">

                            <p class="text-sm font-medium">
                                <?= htmlspecialchars($item['name']) ?>
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                <?= $item['quantity'] ?> buc.
                            </p>

                        </div>

                        <p class="whitespace-nowrap text-sm font-semibold">

                            <?= number_format($item['subtotal'], 2, '.', '') ?> MDL

                        </p>

                    </div>

                <?php endforeach; ?>

                <div class="mb-4 flex justify-between text-sm">

                    <span>Subtotal</span>

                    <span>
                        <?= number_format($cart['subtotal'], 2, '.', '') ?> MDL
                    </span>

                </div>

                <div class="mb-4 flex justify-between text-sm">

                    <span>Livrare</span>

                    <span>

                        <?php if ($cart['delivery'] == 0): ?>

                            Gratuită

                        <?php else: ?>

                            <?= number_format($cart['delivery'], 2, '.', '') ?> MDL

                        <?php endif; ?>

                    </span>

                </div>

                <div class="flex justify-between border-t border-gray-300 pt-4 font-bold">

                    <span>Total</span>

                    <span class="text-xl text-orange-500">

                        <?= number_format($cart['total'], 2, '.', '') ?> MDL

                    </span>

                </div>

                <a href="/pages/cart.php"
                    class="mt-5 block text-sm hover:text-orange-500">

                    <i class="fa-solid fa-arrow-left mr-1"></i>

                    Înapoi la coș

                </a>

            </aside>

        </div>

        <!-- Confirmarea comenzii -->
        <section id="order-success"
            class="hidden rounded-xl border border-gray-200 px-5 py-16 text-center">

            <i class="fa-solid fa-circle-check mb-5 text-5xl text-[#84b735]"></i>

            <h2 class="mb-3 font-condensed text-2xl font-bold">
                Comanda a fost plasată cu succes!
            </h2>

            <p class="mb-3">

                Numărul comenzii:

                <strong id="order-number"></strong>

            </p>

            <p class="mb-6 text-sm text-gray-500">
                Îți mulțumim pentru comandă!
            </p>

            <a href="/pages/index.php"
                class="inline-block rounded-lg bg-[#84b735] px-6 py-3 font-condensed font-semibold text-white hover:bg-green-600">

                CONTINUĂ CUMPĂRĂTURILE

            </a>

        </section>

    </main>

    <?php require __DIR__ . '/../components/contacts.php'; ?>
    <?php require __DIR__ . '/../components/footer.php'; ?>
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>