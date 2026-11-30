<?php
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/ProductService.php';
require_once __DIR__ . '/../../app/Services/CategoryService.php';

// Initializam serviciile.
$productService = new ProductService(new Product($pdo));
$categoryService = new CategoryService(new Category($pdo));

// Preluam produsele si categoriile.
$products = $productService->getAllProducts();
$categories = $categoryService->getAllCategories();

// Produse noi - adaugate in ultimele 30 de zile.
$newProducts = array_filter($products, function ($product) {
    return strtotime($product['created_at']) >= strtotime('-30 days');
});

$newProducts = array_slice($newProducts, 0, 10);

// Produse recomandate.
$recommendedProducts = array_filter($products, function ($product) {
    return $product['is_recommended'] == 1;
});

$recommendedProducts = array_slice($recommendedProducts, 0, 10);

// Produse cu reduceri.
$discountProducts = array_filter($products, function ($product) {
    return $product['sale_price'] !== null
        && $product['sale_price'] < $product['price'];
});

$discountProducts = array_slice($discountProducts, 0, 10);

// Categorii recomandate.
$featuredCategories = array_filter($categories, function ($category) {
    return $category['is_featured'] == 1;
});

$featuredCategories = array_slice($featuredCategories, 0, 10);

?>

<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LaMiCasa</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&family=Roboto+Condensed:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="/css/output.css">

    <!-- JavaScript -->
    <script src="/js/header.js" defer></script>
    <script src="/js/back-to-top.js" defer></script>
    <script src="/js/home.js" defer></script>
    <script src="/js/product-card.js" defer></script>
</head>

<body class="bg-white font-sans">

    <!-- Header -->
    <?php require __DIR__ . '/../components/header.php'; ?>

    <!-- Continut principal -->
    <main class="mx-auto max-w-275 px-4 py-6 lg:py-11">

        <!-- Banner principal -->
        <?php require __DIR__ . '/../components/banner-slider.php'; ?>

        <!-- Produse noi -->
        <?php
        $sectionTitle = 'Produse noi';
        $sectionLink = '/pages/catalog.php?type=new';
        $sectionProducts = $newProducts;

        require __DIR__ . '/../components/product-section.php';
        ?>

        <!-- Top categorii -->
        <?php require __DIR__ . '/../components/category-section.php'; ?>

        <!-- Banner promotional -->
        <?php require __DIR__ . '/../components/banner-slider.php'; ?>

        <!-- Produse recomandate -->
        <?php
        $sectionTitle = 'Recomandate';
        $sectionLink = '/pages/catalog.php?type=recommended';
        $sectionProducts = $recommendedProducts;

        require __DIR__ . '/../components/product-section.php';
        ?>

        <!-- Reduceri -->
        <?php
        $sectionTitle = 'Reduceri';
        $sectionLink = '/pages/catalog.php?type=sale';
        $sectionProducts = $discountProducts;

        require __DIR__ . '/../components/product-section.php';
        ?>

    </main>

    <!-- Contacte -->
    <?php require __DIR__ . '/../components/contacts.php'; ?>

    <!-- Footer -->
    <?php require __DIR__ . '/../components/footer.php'; ?>

    <!-- Navigare mobila -->
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

    <!-- Inapoi sus -->
    <button type="button" id="back-to-top"
        aria-label="Înapoi sus"
        class="fixed bottom-20 right-4 z-30 hidden h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 shadow-md transition-colors hover:bg-orange-500 hover:text-white lg:bottom-5">

        <i class="fa-solid fa-chevron-up"></i>

    </button>

    <!-- Spatiu pentru navigarea mobila -->
    <div class="h-16 lg:hidden" aria-hidden="true"></div>

</body>

</html>