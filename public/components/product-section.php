<?php

/** @var string $sectionTitle */
/** @var string $sectionLink */
/** @var array $sectionProducts */

?>
<section class="my-10" data-carousel>

    <!-- Titlul sectiunii -->
    <div class="mb-5 flex items-center gap-3">

        <h2 class="shrink-0 font-condensed text-lg font-bold uppercase">
            <?= htmlspecialchars($sectionTitle) ?>
        </h2>

        <div class="flex-1 border-t border-gray-300"></div>

        <a href="<?= htmlspecialchars($sectionLink) ?>"
            class="text-right text-xs text-orange-500 hover:underline sm:text-sm">

            Arată toate produsele

        </a>

    </div>

    <?php if (empty($sectionProducts)): ?>

        <p class="py-5 text-center text-sm text-gray-500">
            Nu există produse în această secțiune.
        </p>

    <?php else: ?>

        <!-- Carusel produse -->
        <div class="relative">

            <!-- Lista produselor -->
            <div data-carousel-track
                class="flex gap-3 overflow-x-auto pb-2 sm:gap-4 [scrollbar-width:none]">

                <?php foreach ($sectionProducts as $product): ?>

                    <div class="w-[calc((100%-12px)/2)] shrink-0 snap-start sm:w-[calc((100%-32px)/3)] md:w-[calc((100%-48px)/4)] lg:w-[calc((100%-64px)/5)]">

                        <?php require __DIR__ . '/product-card.php'; ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Sageata stanga -->
            <button type="button" data-carousel-prev
                aria-label="Produsele precedente"
                class="absolute left-0 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-gray-200 bg-white shadow hover:text-orange-500 disabled:hidden">

                <i class="fa-solid fa-chevron-left text-xs"></i>

            </button>

            <!-- Sageata dreapta -->
            <button type="button" data-carousel-next
                aria-label="Produsele următoare"
                class="absolute right-0 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-gray-200 bg-white shadow hover:text-orange-500 disabled:hidden">

                <i class="fa-solid fa-chevron-right text-xs"></i>

            </button>

        </div>

    <?php endif; ?>

</section>