<?php

/** @var array $featuredCategories */

?>
<section class="my-10" data-carousel>

    <!-- Titlu -->
    <div class="mb-5 flex items-center gap-3">

        <h2 class="shrink-0 font-condensed text-lg font-bold">
            TOP CATEGORII
        </h2>

        <div class="flex-1 border-t border-gray-300"></div>

        <a href="/pages/catalog.php"
            class="text-right text-xs text-orange-500 hover:underline sm:text-sm">

            Arată toate categoriile

        </a>

    </div>

    <?php if (empty($featuredCategories)): ?>

        <p class="py-5 text-center text-sm text-gray-500">
            Nu există categorii recomandate.
        </p>

    <?php else: ?>

        <div class="relative">

            <!-- Lista categoriilor -->
            <div data-carousel-track
                class="flex gap-3 overflow-x-auto pb-2 [scrollbar-width:none]">

                <?php foreach ($featuredCategories as $category): ?>

                    <a href="/pages/catalog.php?category=<?= urlencode($category['slug']) ?>"
                        class="flex min-h-28 w-[calc((100%-12px)/2)] shrink-0 snap-start items-center justify-center rounded-xl border border-orange-500 p-4 text-center font-condensed text-base font-bold uppercase text-gray-700 hover:bg-orange-50 hover:text-orange-500 sm:w-[calc((100%-24px)/3)] md:w-[calc((100%-36px)/4)] lg:w-[calc((100%-60px)/6)]">

                        <?= htmlspecialchars($category['name']) ?>

                    </a>

                <?php endforeach; ?>

            </div>

            <!-- Sageata stanga -->
            <button type="button" data-carousel-prev
                aria-label="Categoriile precedente"
                class="absolute left-0 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-gray-200 bg-white shadow hover:text-orange-500 disabled:hidden">

                <i class="fa-solid fa-chevron-left text-xs"></i>

            </button>

            <!-- Sageata dreapta -->
            <button type="button" data-carousel-next
                aria-label="Categoriile următoare"
                class="absolute right-0 top-1/2 z-20 flex h-8 w-8 -translate-y-1/2 cursor-pointer items-center justify-center rounded-full border border-gray-200 bg-white shadow hover:text-orange-500 disabled:hidden">

                <i class="fa-solid fa-chevron-right text-xs"></i>

            </button>

        </div>

    <?php endif; ?>

</section>