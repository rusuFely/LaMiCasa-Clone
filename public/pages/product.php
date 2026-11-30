<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/ProductService.php';

$productService = new ProductService(new Product($pdo));

// Preluam ID-ul produsului din URL.
$id = (int) ($_GET['id'] ?? 0);

// Preluam produsul din baza de date.
try {
    $product = $productService->getById($id);
} catch (PDOException $e) {
    http_response_code(500);
    exit('A aparut o eroare.');
} catch (InvalidArgumentException | RuntimeException $e) {
    http_response_code(404);
    exit('Produsul nu a fost gasit.');
}

// Verificam daca produsul are reducere.
$hasDiscount = $product['sale_price'] !== null
    && $product['sale_price'] < $product['price'];

// Stabilim pretul actual.
$currentPrice = $hasDiscount
    ? $product['sale_price']
    : $product['price'];

// Calculam procentul reducerii.
$discountPercent = 0;

if ($hasDiscount && $product['price'] > 0) {
    $discountPercent = round(
        (1 - $product['sale_price'] / $product['price']) * 100
    );
}

// Verificam daca produsul este in stoc.
$inStock = $product['stock'] > 0;
// Verificam daca produsul este nou.
$isNew = strtotime($product['created_at']) >= strtotime('-30 days');

// Verificam daca produsul este recomandat.
$isRecommended = $product['is_recommended'] == 1;

// Construim calea categoriilor produsului.
$categoryPath = [];
$parentId = null;

foreach ($product['categories'] as $category) {

    if ($category['parent_id'] === null) {
        $categoryPath[] = $category;
        $parentId = $category['id'];
        break;
    }
}

// Cautam subcategoria si sub-subcategoria.
while ($parentId !== null) {

    $found = false;

    foreach ($product['categories'] as $category) {

        if ($category['parent_id'] == $parentId) {

            $categoryPath[] = $category;
            $parentId = $category['id'];
            $found = true;

            break;
        }
    }

    if (!$found) {
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($product['name']) ?> | LaMiCasa</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/product-card.js" defer></script>
    <script src="/js/favorites.js" defer></script>
</head>

<body class="bg-white font-sans text-gray-800">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <?php

    // Verificam daca produsul este deja in favorite.
    $isFavorite = false;

    foreach ($headerFavorites as $favorite) {

        if ($favorite['id'] == $product['id']) {
            $isFavorite = true;
            break;
        }
    }

    ?>

    <main class="mx-auto max-w-275 px-4 py-8 lg:py-10">

        <!-- Calea de navigare -->
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-gray-500">

            <a href="/pages/index.php" class="hover:text-orange-500">
                Prima pagină
            </a>

            <?php foreach ($categoryPath as $category): ?>

                <span>/</span>

                <a href="/pages/catalog.php?category=<?= urlencode($category['slug']) ?>"
                    class="hover:text-orange-500">

                    <?= htmlspecialchars($category['name']) ?>

                </a>

            <?php endforeach; ?>

            <span>/</span>

            <span>
                <?= htmlspecialchars($product['name']) ?>
            </span>

        </nav>

        <!-- Informatiile produsului -->
        <section data-product-card
            class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:gap-12">

            <!-- Imaginea produsului -->
            <div class="relative rounded-xl border border-gray-200 p-6">
                <!-- Etichetele produsului -->
                <div class="absolute top-6 right-4 z-10 flex flex-col gap-2">

                    <?php if ($hasDiscount): ?>

                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500 text-xs font-bold text-white">
                            -<?= $discountPercent ?>%
                        </span>

                    <?php endif; ?>

                    <?php if ($isNew): ?>

                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-green-700 text-xs font-bold text-white">
                            NOU
                        </span>

                    <?php endif; ?>

                    <?php if ($isRecommended): ?>

                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white">
                            HOT
                        </span>

                    <?php endif; ?>

                </div>

                <?php if (!empty($product['image_path'])): ?>

                    <img
                        src="<?= htmlspecialchars($product['image_path']) ?>"
                        alt="<?= htmlspecialchars($product['name']) ?>"
                        class="h-64 w-full object-contain lg:h-96">

                <?php else: ?>

                    <i class="fa-solid fa-box-open text-7xl text-gray-300"></i>

                <?php endif; ?>

            </div>

            <!-- Detaliile produsului -->
            <div>

                <h1 class="mb-5 font-condensed text-2xl font-bold lg:text-3xl">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <!-- Pretul -->
                <div class="mb-4 flex flex-wrap items-center gap-3">

                    <?php if ($hasDiscount): ?>

                        <span class="text-lg text-gray-400 line-through">
                            <?= number_format($product['price'], 2) ?> MDL
                        </span>

                    <?php endif; ?>

                    <span class="text-2xl font-bold text-orange-500">
                        <?= number_format($currentPrice, 2) ?> MDL
                    </span>

                </div>

                <?php if ($inStock): ?>

                    <p class="mb-5 text-sm text-green-600">
                        <i class="fa-solid fa-check"></i>
                        În stoc
                    </p>

                    <!-- Informatii despre livrarea gratuita -->
                    <div class="mb-5 rounded-xl border border-dashed border-gray-300 p-4 text-sm">

                        Adăugați produse în valoare de

                        <span class="font-medium text-orange-500">
                            399.00 MDL
                        </span>

                        și veți beneficia de livrare gratuită.

                    </div>

                    <!-- Cantitate si adaugare in cos -->
                    <div class="mb-6 flex flex-wrap items-center gap-4">

                        <div class="flex">

                            <button type="button"
                                data-quantity-minus
                                aria-label="Micșorează cantitatea"
                                class="h-11 w-10 cursor-pointer border border-gray-300 hover:bg-gray-100">
                                -
                            </button>

                            <input
                                type="number"
                                data-quantity
                                value="1"
                                min="1"
                                max="<?= (int) $product['stock'] ?>"
                                aria-label="Cantitate"
                                readonly
                                class="h-11 w-12 border-y border-gray-300 text-center">

                            <button type="button"
                                data-quantity-plus
                                aria-label="Mărește cantitatea"
                                class="h-11 w-10 cursor-pointer border border-gray-300 hover:bg-gray-100">
                                +
                            </button>

                        </div>
                        <button type="button"
                            data-add-to-cart
                            data-product-id="<?= (int) $product['id'] ?>"
                            class="h-10 cursor-pointer rounded bg-[#84b735] px-5 font-condensed text-sm font-bold text-white hover:bg-green-700">

                            ADAUGĂ ÎN COȘ

                        </button>

                    </div>

                <?php else: ?>

                    <p class="mb-6 font-bold text-gray-500">
                        STOC EPUIZAT
                    </p>

                <?php endif; ?>

                <!-- Adaugare la favorite -->
                <button type="button"
                    data-add-to-favorites
                    data-product-id="<?= $product['id'] ?>"
                    data-favorite="<?= $isFavorite ? '1' : '0' ?>"
                    class="my-5 flex items-center gap-2 text-sm text-gray-600 hover:text-orange-500">

                    <i class="<?= $isFavorite ? 'fa-solid text-red-600' : 'fa-regular' ?> fa-heart text-xl"></i>

                    <span>

                        <?= $isFavorite
                            ? 'Elimină din lista de dorințe'
                            : 'Adaugă la lista de dorințe' ?>

                    </span>

                </button>

                <!-- Caracteristicile produsului -->
                <div class="space-y-3 border-t border-gray-200 pt-5 text-sm">

                    <?php if (!empty($product['barcode'])): ?>

                        <p>
                            <strong>Cod de bare:</strong>
                            <?= htmlspecialchars($product['barcode']) ?>
                        </p>

                    <?php endif; ?>

                    <?php if (!empty($product['sku'])): ?>

                        <p>
                            <strong>SKU:</strong>
                            <?= htmlspecialchars($product['sku']) ?>
                        </p>

                    <?php endif; ?>

                    <?php if (!empty($product['brand_name'])): ?>

                        <p>
                            <strong>Brand:</strong>

                            <a href="/pages/catalog.php?brand=<?= urlencode($product['brand_slug']) ?>"
                                class="hover:text-orange-500">

                                <?= htmlspecialchars($product['brand_name']) ?>

                            </a>
                        </p>

                    <?php endif; ?>

                    <?php if (!empty($product['categories'])): ?>

                        <div>

                            <strong>Categorii:</strong>

                            <div class="mt-2 flex flex-wrap gap-2">

                                <?php foreach ($product['categories'] as $category): ?>

                                    <a href="/pages/catalog.php?category=<?= urlencode($category['slug']) ?>"
                                        class="rounded bg-gray-100 px-3 py-1 hover:text-orange-500">

                                        <?= htmlspecialchars($category['name']) ?>

                                    </a>

                                <?php endforeach; ?>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </section>

        <!-- Descrierea produsului -->
        <section class="my-10 border-t border-gray-200 pt-6">

            <h2 class="mb-4 mt-4 font-condensed text-xl font-bold">
                DESCRIERE
            </h2>

            <?php if (!empty($product['description'])): ?>

                <p class=" text-sm leading-7">
                    <?= htmlspecialchars($product['description']) ?>
                </p>

            <?php else: ?>

                <p class="text-sm text-gray-500">
                    Descrierea produsului nu este disponibilă.
                </p>

            <?php endif; ?>

        </section>

    </main>

    <?php require __DIR__ . '/../components/contacts.php'; ?>
    <?php require __DIR__ . '/../components/footer.php'; ?>
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

    <div class="h-16 lg:hidden"></div>

</body>

</html>