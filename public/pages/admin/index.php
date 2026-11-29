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

        <!-- Sectiunea produse -->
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
            <p id="products-message"
                class="mb-4 hidden text-sm">
            </p>

            <!-- Formular creare si editare produs -->
            <form id="product-form"
                class="mb-8 hidden space-y-4 rounded border border-gray-300 p-5 text-sm">

                <h3 id="form-title"
                    class="font-condensed text-xl font-bold">
                    Adăugare produs
                </h3>

                <!-- ID-ul produsului pentru editare -->
                <input type="hidden" name="product_id">

                <!-- Indicator pentru categoriile trimise -->
                <input type="hidden" name="categories_submitted" value="1">

                <!-- Indicator pentru stergerea imaginii -->
                <input type="hidden" name="remove_image" value="0">

                <!-- Denumire -->
                <div>
                    <label for="product-name" class="mb-1 block font-medium">
                        Denumire
                    </label>

                    <input type="text" id="product-name"
                        name="name" required maxlength="100"
                        class="w-full rounded border border-gray-300 p-2.5">
                </div>

                <!-- Slug -->
                <div>
                    <label for="product-slug" class="mb-1 block font-medium">
                        Slug
                    </label>

                    <input type="text" id="product-slug"
                        name="slug" required maxlength="255"
                        pattern="[a-z0-9]+(-[a-z0-9]+)*"
                        placeholder="denumirea-produsului"
                        class="w-full rounded border border-gray-300 p-2.5">
                </div>

                <!-- Brand -->
                <div>
                    <label for="product-brand" class="mb-1 block font-medium">
                        Brand
                    </label>

                    <select id="product-brand" name="brand_id"
                        class="w-full rounded border border-gray-300 p-2.5">

                        <option value="">Fără brand</option>

                    </select>
                </div>

                <!-- Arbore categorii -->
                <div>
                    <p class="mb-1 font-medium">
                        Categorii
                    </p>

                    <p class="mb-3 text-xs text-gray-500">
                        Deschide ramurile și selectează categoriile produsului.
                    </p>

                    <div id="categories-tree"
                        class="max-h-80 overflow-y-auto rounded border border-gray-300 p-4">

                    </div>

                    <p id="selected-categories"
                        class="mt-3 text-xs text-gray-600">
                        Nicio categorie selectată.
                    </p>
                </div>

                <!-- Pret si pret redus -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label for="product-price" class="mb-1 block font-medium">
                            Preț (MDL)
                        </label>

                        <input type="number" id="product-price"
                            name="price" required min="0.01"
                            max="99999999.99" step="0.01"
                            class="w-full rounded border border-gray-300 p-2.5">
                    </div>

                    <div>
                        <label for="product-sale-price" class="mb-1 block font-medium">
                            Preț redus (MDL)
                        </label>

                        <input type="number" id="product-sale-price"
                            name="sale_price" min="0.01"
                            max="99999999.99" step="0.01"
                            class="w-full rounded border border-gray-300 p-2.5">
                    </div>

                </div>

                <!-- Stoc si SKU -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>
                        <label for="product-stock" class="mb-1 block font-medium">
                            Stoc
                        </label>

                        <input type="number" id="product-stock"
                            name="stock" required min="0"
                            step="1" value="0"
                            class="w-full rounded border border-gray-300 p-2.5">
                    </div>

                    <div>
                        <label for="product-sku" class="mb-1 block font-medium">
                            SKU
                        </label>

                        <input type="text" id="product-sku"
                            name="sku" maxlength="100"
                            class="w-full rounded border border-gray-300 p-2.5">
                    </div>

                </div>

                <!-- Cod de bare -->
                <div>
                    <label for="product-barcode" class="mb-1 block font-medium">
                        Cod de bare
                    </label>

                    <input type="text" id="product-barcode"
                        name="barcode" maxlength="100"
                        class="w-full rounded border border-gray-300 p-2.5">
                </div>

                <!-- Descriere -->
                <div>
                    <label for="product-description" class="mb-1 block font-medium">
                        Descriere
                    </label>

                    <textarea id="product-description"
                        name="description" rows="5"
                        class="w-full rounded border border-gray-300 p-2.5"></textarea>
                </div>

                <!-- Imagine existenta -->
                <div id="current-image-container" class="hidden">

                    <p class="mb-2 font-medium">
                        Imaginea actuală
                    </p>

                    <img id="current-image"
                        alt="Imaginea produsului"
                        class="mb-3 h-32 w-32 rounded border border-gray-200 object-contain">

                    <button type="button" id="remove-image-btn"
                        class="cursor-pointer text-sm text-red-600 hover:underline">

                        Elimină imaginea

                    </button>

                </div>

                <!-- Incarcare imagine -->
                <div>
                    <label for="product-image" class="mb-1 block font-medium">
                        Imagine produs
                    </label>

                    <input type="file" id="product-image"
                        name="image" accept="image/*"
                        class="w-full rounded border border-gray-300 p-2.5">

                    <p class="mt-1 text-xs text-gray-500">
                        Dimensiune maximă: 2 MB.
                    </p>
                </div>

                <!-- Produs recomandat -->
                <label class="flex cursor-pointer items-center gap-2">

                    <input type="checkbox"
                        name="is_recommended" value="1">

                    Produs recomandat

                </label>

                <!-- Butoane formular -->
                <div class="flex flex-wrap gap-3">

                    <button type="submit" id="save-product-btn"
                        class="cursor-pointer rounded bg-[#84b735] px-5 py-2.5 font-medium text-white hover:bg-lime-700">

                        Salvează produsul

                    </button>

                    <button type="button" id="cancel-product-btn"
                        class="cursor-pointer rounded border border-gray-300 px-5 py-2.5 hover:bg-gray-100">

                        Anulează

                    </button>

                </div>

            </form>

            <!-- Tabelul produselor -->
            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-100">

                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Imagine</th>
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