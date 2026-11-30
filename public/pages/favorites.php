<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/FavoriteService.php';

// Favoritele sunt disponibile utilizatorilor autentificati.
if (!isset($_SESSION['user_id'])) {
    header('Location: /pages/login.php');
    exit;
}

$favoriteService = new FavoriteService($pdo);

$favorites = $favoriteService->getFavorites(
    $_SESSION['user_id']
);

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lista de dorințe - LaMiCasa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/product-card.js" defer></script>
    <script src="/js/favorites.js" defer></script>

</head>

<body class="font-sans">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <!-- Titlul paginii -->
    <section class="bg-gray-100 px-4 py-8 text-center">

        <h1 class="font-condensed text-3xl font-bold">
            LISTA DE DORINȚE
        </h1>

    </section>

    <main class="mx-auto min-h-96 max-w-275 px-4 py-10">

        <?php if (empty($favorites)): ?>

            <!-- Lista goala -->
            <div class="py-12 text-center">

                <i class="fa-regular fa-heart mb-5 text-5xl text-gray-300"></i>

                <h2 class="mb-3 font-condensed text-2xl font-semibold">
                    Lista de dorințe este goală
                </h2>

                <p class="mb-6 text-sm text-gray-500">
                    Adaugă produsele preferate pentru a le găsi mai ușor.
                </p>

                <a href="/pages/catalog.php"
                    class="inline-block rounded bg-[#84b735] px-6 py-3 font-condensed text-sm font-semibold text-white hover:bg-lime-700">

                    VEZI PRODUSELE

                </a>

            </div>

        <?php else: ?>

            <p class="mb-6 text-sm text-gray-500">
                <?= count($favorites) ?> produse în lista de dorințe
            </p>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">

                <?php foreach ($favorites as $product): ?>

                    <div class="relative">

                        <!-- Eliminare din favorite -->
                        <button type="button"
                            data-remove-favorite
                            data-product-id="<?= $product['id'] ?>"
                            aria-label="Elimină din favorite"
                            class="absolute right-2 top-2 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-white text-gray-500 shadow hover:text-red-600">

                            <i class="fa-solid fa-xmark"></i>

                        </button>

                        <?php require __DIR__ . '/../components/product-card.php'; ?>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

    <?php require __DIR__ . '/../components/contacts.php'; ?>
    <?php require __DIR__ . '/../components/footer.php'; ?>
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>