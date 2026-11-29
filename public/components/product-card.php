<?php

/** @var array $product */

// Verificam daca produsul are reducere.
$hasDiscount = $product['sale_price'] !== null
    && $product['sale_price'] < $product['price'];

// Pretul actual.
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

// Verificam daca produsul este nou.
$isNew = strtotime($product['created_at']) >= strtotime('-30 days');

// Verificam daca produsul este recomandat.
$isRecommended = $product['is_recommended'] == 1;

// Verificam disponibilitatea.
$inStock = $product['stock'] > 0;

// Link catre pagina produsului.
$productLink = '/pages/product.php?id=' . (int) $product['id'];

?>

<article data-product-card
    class="flex h-full flex-col rounded-xl border border-gray-200 bg-white p-3 text-center">

    <!-- Imagine si etichete -->
    <div class="relative mb-3">

        <!-- Etichete produs -->
        <div class="absolute left-0 top-0 z-10 flex flex-col gap-2">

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

        <!-- Imagine produs -->
        <a href="<?= $productLink ?>"
            class="flex h-40 items-center justify-center">

            <?php if (!empty($product['image_path'])): ?>

                <img src="<?= htmlspecialchars($product['image_path']) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>"
                    loading="lazy"
                    class="h-full w-full object-contain">

            <?php else: ?>

                <i class="fa-solid fa-box-open text-4xl text-gray-300"></i>

            <?php endif; ?>

        </a>

    </div>

    <!-- Denumire produs -->
    <a href="<?= $productLink ?>"
        class="mb-2 font-condensed text-sm font-medium leading-5 text-gray-800 hover:text-orange-500">

        <?= htmlspecialchars($product['name']) ?>

    </a>

    <!-- Categoria produsului -->
    <?php if (!empty($product['category_name'])): ?>

        <p class="mb-3 text-xs text-gray-400">
            <?= htmlspecialchars($product['category_name']) ?>
        </p>

    <?php endif; ?>

    <!-- Pret si butoane -->
    <div class="mt-auto pt-3">

        <!-- Pret -->
        <div class="mb-3 flex flex-wrap items-center justify-center gap-1">

            <?php if ($hasDiscount): ?>

                <span class="text-xs text-gray-400 line-through">
                    <?= number_format($product['price'], 2, '.', '') ?> MDL
                </span>

            <?php endif; ?>

            <span class="text-sm font-bold text-orange-500">
                <?= number_format($currentPrice, 2, '.', '') ?> MDL
            </span>

        </div>

        <?php if ($inStock): ?>

            <!-- Selector cantitate -->
            <div class="mb-3 flex justify-center">

                <button type="button" data-quantity-minus
                    aria-label="Micșorează cantitatea"
                    class="h-8 w-7 cursor-pointer border border-gray-200 hover:bg-gray-100">

                    -

                </button>

                <input type="number" data-quantity
                    aria-label="Cantitate"
                    value="1" min="1"
                    max="<?= (int) $product['stock'] ?>"
                    readonly
                    class="h-8 w-9 border-y border-gray-200 text-center text-xs">

                <button type="button" data-quantity-plus
                    aria-label="Mărește cantitatea"
                    class="h-8 w-7 cursor-pointer border border-gray-200 hover:bg-gray-100">

                    +

                </button>

            </div>

            <!-- Adaugare in cos -->
            <button type="button"
                data-add-to-cart
                data-product-id="<?= (int) $product['id'] ?>"
                class="cursor-pointer rounded bg-[#84b735] px-3 py-2.5 font-condensed text-xs font-bold text-white hover:bg-lime-700">

                ADAUGĂ ÎN COȘ

            </button>

        <?php else: ?>

            <p class="mb-3 text-xs font-medium text-gray-500">
                STOC EPUIZAT
            </p>

            <a href="<?= $productLink ?>"
                class="inline-block rounded bg-[#84b735] px-3 py-2.5 font-condensed text-xs font-bold text-white hover:bg-lime-700">

                CITEȘTE MAI MULT

            </a>

        <?php endif; ?>

    </div>

</article>