<aside class="w-full lg:w-62 lg:shrink-0 lg:border-r lg:border-gray-200 lg:pr-7">

    <h2 class="mb-3 border-b border-gray-200 px-3 pb-3 font-condensed text-base font-bold">
        CONTUL MEU
    </h2>

    <nav class="flex flex-col text-sm font-medium">

        <a href="/pages/orders.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'orders' ? 'bg-gray-100' : '' ?>">
            Comenzi
        </a>

        <a href="/pages/address.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'address' ? 'bg-gray-100' : '' ?>">
            Adresă
        </a>

        <a href="/pages/account.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'account' ? 'bg-gray-100' : '' ?>">
            Detalii cont
        </a>

        <a href="/pages/favorites.php"
            class="rounded-xl px-3 py-2.5 hover:bg-gray-100 <?= $activePage === 'favorites' ? 'bg-gray-100' : '' ?>">
            Lista de dorințe
        </a>

        <button
            type="button"
            id="logout-btn"
            class="cursor-pointer rounded-xl px-3 py-2.5 text-left hover:bg-gray-100">
            Deconectare
        </button>

    </nav>

</aside>