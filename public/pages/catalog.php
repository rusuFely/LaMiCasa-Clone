<?php

session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../app/Services/ProductService.php';
require_once __DIR__ . '/../../app/Services/CategoryService.php';
require_once __DIR__ . '/../../app/Services/BrandService.php';

$productService = new ProductService(new Product($pdo));
$categoryService = new CategoryService(new Category($pdo));
$brandService = new BrandService(new Brand($pdo));

// Preluam datele din baza de date.
$products = $productService->getAllProducts();
$categories = $categoryService->getAllCategories();
$brands = $brandService->getAllBrands();

// Preluam textul cautat.
$search = $_GET['q'] ?? '';

if (!is_string($search)) {
    $search = '';
}

$search = trim($search);

// Preluam filtrele din URL.
$categorySlug = $_GET['category'] ?? '';
$selectedCategories = $_GET['categories'] ?? [];

if (!is_array($selectedCategories)) {
    $selectedCategories = [];
}

// Pastram categoria accesata din Home sau header.
if (is_string($categorySlug) && $categorySlug !== '') {
    $selectedCategories[] = $categorySlug;
}
$brandSlug = $_GET['brand'] ?? '';
if (!is_string($brandSlug)) {
    $brandSlug = '';
}
$type = $_GET['type'] ?? '';
if (!is_string($type)) {
    $type = '';
}
$minPrice = $_GET['min_price'] ?? '';
if (!is_string($minPrice)) {
    $minPrice = '';
}
$maxPrice = $_GET['max_price'] ?? '';
if (!is_string($maxPrice)) {
    $maxPrice = '';
}
$sort = $_GET['sort'] ?? '';
if (!is_string($sort)) {
    $sort = '';
}

// Titlul initial al paginii.
$pageTitle = 'Catalog de produse';

$selectedCategory = null;
$selectedBrand = null;

// ==========================
// FILTRARE DUPA CATEGORII
// ==========================

if (!empty($selectedCategories)) {
    $categoryProducts = [];
    $categoryCount = 0;

    foreach ($categories as $category) {
        if (in_array($category['slug'], $selectedCategories, true)) {
            $items = $categoryService->getProducts((int) $category['id']);

            // Folosim ID-ul pentru a evita produsele duplicate.
            foreach ($items as $item) {
                $categoryProducts[$item['id']] = $item;
            }

            $selectedCategory = $category;
            $categoryCount++;
        }
    }

    $products = $categoryProducts;

    if ($categoryCount === 1) {
        $pageTitle = $selectedCategory['name'];
    } elseif ($categoryCount === 0) {
        $pageTitle = 'Categoria nu a fost găsită';
    }
}

// ==========================
// FILTRARE DUPA BRAND
// ==========================

if ($brandSlug !== '') {

    foreach ($brands as $brand) {

        if ($brand['slug'] === $brandSlug) {

            $selectedBrand = $brand;

            break;
        }
    }

    if ($selectedBrand !== null) {

        $products = array_filter($products, function ($product) use ($selectedBrand) {

            return $product['brand_id'] == $selectedBrand['id'];
        });

        if ($selectedCategory === null && $type === '') {
            $pageTitle = $selectedBrand['name'];
        }
    } else {

        $products = [];
        $pageTitle = 'Brandul nu a fost găsit';
    }
}

// ==========================
// FILTRARE DUPA TIP
// ==========================

// Produse noi.
if ($type === 'new') {

    $pageTitle = 'Produse noi';

    $products = array_filter($products, function ($product) {

        return strtotime($product['created_at']) >= strtotime('-30 days');
    });
}

// Produse recomandate.
if ($type === 'recommended') {

    $pageTitle = 'Produse recomandate';

    $products = array_filter($products, function ($product) {

        return $product['is_recommended'] == 1;
    });
}

// Produse cu reduceri.
if ($type === 'sale') {

    $pageTitle = 'Produse cu reduceri';

    $products = array_filter($products, function ($product) {

        return $product['sale_price'] !== null
            && $product['sale_price'] < $product['price'];
    });
}

// ==========================
// CAUTAREA PRODUSELOR
// ==========================

if ($search !== '') {

    $pageTitle = 'Rezultate pentru: ' . $search;

    $products = array_filter($products, function ($product) use ($search) {

        return mb_stripos($product['name'], $search) !== false; // aceasta caută un text în interiorul altui text, fără să facă diferență între majuscule și minuscule.
    });
}

// ==========================
// FILTRARE DUPA PRET
// ==========================

$filteredProducts = [];

foreach ($products as $product) {

    // Folosim pretul redus daca exista o reducere.
    $price = $product['price'];

    if (
        $product['sale_price'] !== null &&
        $product['sale_price'] < $product['price']
    ) {
        $price = $product['sale_price'];
    }

    // Verificam pretul minim.
    if (is_numeric($minPrice) && $price < $minPrice) {
        continue;
    }

    // Verificam pretul maxim.
    if (is_numeric($maxPrice) && $price > $maxPrice) {
        continue;
    }

    // Retinem pretul actual pentru sortare.
    $product['current_price'] = $price;

    $filteredProducts[] = $product;
}

$products = $filteredProducts;

// ==========================
// SORTAREA PRODUSELOR
// ==========================

if ($sort === 'price_asc') {

    usort($products, function ($a, $b) {

        return $a['current_price'] <=> $b['current_price'];
    });
} elseif ($sort === 'price_desc') {

    usort($products, function ($a, $b) {

        return $b['current_price'] <=> $a['current_price'];
    });
} else {

    // Produsele adaugate recent apar primele.
    usort($products, function ($a, $b) {

        return $b['id'] <=> $a['id'];
    });
}

// Sortam brandurile alfabetic.
usort($brands, function ($a, $b) {

    return strcmp($a['name'], $b['name']);
});

// Link pentru resetarea filtrelor.
$resetLink = '/pages/catalog.php';

if ($type !== '') {
    $resetLink .= '?type=' . urlencode($type);
}

?>

<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle) ?> | LaMiCasa</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/product-card.js" defer></script>

</head>

<body class="bg-white font-sans text-gray-800">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <main class="mx-auto max-w-275 px-4 py-8">

        <!-- Calea de navigare -->
        <nav class="mb-5 flex flex-wrap gap-2 text-xs text-gray-500">

            <a href="/pages/index.php" class="hover:text-orange-500">
                Prima pagină
            </a>

            <span>/</span>

            <a href="/pages/catalog.php" class="hover:text-orange-500">
                Catalog
            </a>

            <?php if ($pageTitle !== 'Catalog de produse'): ?>

                <span>/</span>

                <span><?= htmlspecialchars($pageTitle) ?></span>

            <?php endif; ?>

        </nav>

        <!-- Titlul paginii -->
        <h1 class="mb-8 font-condensed text-2xl font-bold uppercase">
            <?= htmlspecialchars($pageTitle) ?>
        </h1>

        <div class="flex flex-col gap-6 lg:flex-row">

            <!-- ==========================
                 FILTRE
            =========================== -->

            <aside class="w-full shrink-0 lg:w-56">

                <form method="GET"
                    action="/pages/catalog.php"
                    class="rounded-lg border border-gray-200 p-4">

                    <h2 class="mb-5 font-condensed text-xl font-bold">
                        FILTRE
                    </h2>

                    <!-- Pastram textul cautat. -->
                    <?php if ($search !== ''): ?>

                        <input type="hidden"
                            name="q"
                            value="<?= htmlspecialchars($search) ?>">

                    <?php endif; ?>

                    <!-- Pastram tipul produselor -->
                    <?php if ($type !== ''): ?>

                        <input type="hidden"
                            name="type"
                            value="<?= htmlspecialchars($type) ?>">

                    <?php endif; ?>



                    <!-- Filtrare dupa categorii -->
                    <div class="mb-5">
                        <h3 class="mb-3 text-sm font-bold">Categorii</h3>

                        <div class="max-h-72 space-y-2 overflow-y-auto text-sm">
                            <?php foreach ($categories as $parent): ?>
                                <?php if ($parent['parent_id'] === null): ?>

                                    <label class="flex cursor-pointer items-start gap-2">
                                        <input type="checkbox" name="categories[]"
                                            value="<?= htmlspecialchars($parent['slug']) ?>"
                                            <?= in_array($parent['slug'], $selectedCategories, true) ? 'checked' : '' ?>
                                            class="mt-1 shrink-0 accent-[#84b735]">
                                        <span class="font-medium"><?= htmlspecialchars($parent['name']) ?></span>
                                    </label>

                                    <?php foreach ($categories as $child): ?>
                                        <?php if ($child['parent_id'] == $parent['id']): ?>

                                            <label class="ml-4 flex cursor-pointer items-start gap-2">
                                                <input type="checkbox" name="categories[]"
                                                    value="<?= htmlspecialchars($child['slug']) ?>"
                                                    <?= in_array($child['slug'], $selectedCategories, true) ? 'checked' : '' ?>
                                                    class="mt-1 shrink-0 accent-[#84b735]">
                                                <span><?= htmlspecialchars($child['name']) ?></span>
                                            </label>

                                            <?php foreach ($categories as $subchild): ?>
                                                <?php if ($subchild['parent_id'] == $child['id']): ?>

                                                    <label class="ml-8 flex cursor-pointer items-start gap-2">
                                                        <input type="checkbox" name="categories[]"
                                                            value="<?= htmlspecialchars($subchild['slug']) ?>"
                                                            <?= in_array($subchild['slug'], $selectedCategories, true) ? 'checked' : '' ?>
                                                            class="mt-1 shrink-0 accent-[#84b735]">
                                                        <span><?= htmlspecialchars($subchild['name']) ?></span>
                                                    </label>

                                                <?php endif; ?>
                                            <?php endforeach; ?>

                                        <?php endif; ?>
                                    <?php endforeach; ?>

                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Filtrare dupa brand -->
                    <div class="mb-5">

                        <label for="brand" class="mb-2 block text-sm font-bold">
                            Brand
                        </label>

                        <select id="brand"
                            name="brand"
                            class="w-full rounded border border-gray-300 p-2 text-sm">

                            <option value="">Toate brandurile</option>

                            <?php foreach ($brands as $brand): ?>

                                <option
                                    value="<?= htmlspecialchars($brand['slug']) ?>"
                                    <?= $brandSlug === $brand['slug'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars($brand['name']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- Filtrare dupa pret -->
                    <div class="mb-5">

                        <h3 class="mb-2 text-sm font-bold">
                            Preț (MDL)
                        </h3>

                        <div class="grid grid-cols-2 gap-2">

                            <input type="number"
                                name="min_price"
                                min="0"
                                step="0.01"
                                placeholder="Min"
                                value="<?= htmlspecialchars($minPrice) ?>"
                                class="w-full rounded border border-gray-300 p-2 text-sm">

                            <input type="number"
                                name="max_price"
                                min="0"
                                step="0.01"
                                placeholder="Max"
                                value="<?= htmlspecialchars($maxPrice) ?>"
                                class="w-full rounded border border-gray-300 p-2 text-sm">

                        </div>

                    </div>

                    <!-- Sortarea produselor -->
                    <div class="mb-5">

                        <label for="sort" class="mb-2 block text-sm font-bold">
                            Sortare
                        </label>

                        <select id="sort"
                            name="sort"
                            class="w-full rounded border border-gray-300 p-2 text-sm">

                            <option value="">
                                Implicită
                            </option>

                            <option value="price_asc"
                                <?= $sort === 'price_asc' ? 'selected' : '' ?>>
                                Preț crescător
                            </option>

                            <option value="price_desc"
                                <?= $sort === 'price_desc' ? 'selected' : '' ?>>
                                Preț descrescător
                            </option>

                        </select>

                    </div>

                    <!-- Aplicarea filtrelor -->
                    <button type="submit"
                        class="w-full cursor-pointer rounded bg-[#84b735] px-4 py-3 font-condensed text-sm font-bold text-white hover:bg-green-700">

                        APLICĂ FILTRELE

                    </button>

                    <!-- Resetarea filtrelor -->
                    <a href="<?= htmlspecialchars($resetLink) ?>"
                        class="mt-3 block text-center text-sm text-gray-500 hover:text-orange-500">

                        Resetează filtrele

                    </a>

                </form>

            </aside>

            <!-- ==========================
                 PRODUSE
            =========================== -->

            <section class="min-w-0 flex-1">

                <!-- Numarul produselor -->
                <div class="mb-5 border-b border-gray-200 pb-3">

                    <p class="text-sm text-gray-500">

                        Produse găsite:
                        <strong><?= count($products) ?></strong>

                    </p>

                </div>

                <?php if (empty($products)): ?>

                    <div class="rounded-lg border border-gray-200 py-16 text-center">

                        <i class="fa-solid fa-box-open mb-4 text-4xl text-gray-300"></i>

                        <p class="text-sm text-gray-500">
                            Nu au fost găsite produse.
                        </p>

                    </div>

                <?php else: ?>

                    <!-- Grila de produse -->
                    <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-4">

                        <?php foreach ($products as $product): ?>

                            <?php require __DIR__ . '/../components/product-card.php'; ?>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </section>

        </div>

    </main>

    <?php require __DIR__ . '/../components/contacts.php'; ?>
    <?php require __DIR__ . '/../components/footer.php'; ?>
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

    <div class="h-16 lg:hidden"></div>

</body>

</html>