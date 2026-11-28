<aside class="w-full lg:w-62 lg:shrink-0 lg:border-r lg:border-gray-200 lg:pr-7">

    <h2 class="mb-3 border-b border-gray-200 px-3 pb-3 font-condensed text-base font-bold">
        ADMINISTRARE
    </h2>

    <nav class="flex flex-col text-sm font-medium">

        <a href="/pages/admin/index.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'products' ? 'bg-gray-100' : '' ?>">
            Produse
        </a>

        <a href="/pages/admin/categories.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'categories' ? 'bg-gray-100' : '' ?>">
            Categorii
        </a>

        <a href="/pages/admin/brands.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'brands' ? 'bg-gray-100' : '' ?>">
            Branduri
        </a>

        <a href="/pages/admin/orders.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'orders' ? 'bg-gray-100' : '' ?>">
            Comenzi
        </a>

        <hr class="my-3 border-gray-200">

        <a href="/pages/index.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100">
            Vezi magazinul
        </a>

        <button type="button" id="logout-btn"
            class="cursor-pointer rounded-xl px-3 py-2.5 text-left hover:bg-gray-100">
            Deconectare
        </button>

    </nav>

</aside>