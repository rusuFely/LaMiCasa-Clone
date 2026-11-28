<?php

require_once __DIR__ . '/auth.php';

$activePage = 'brands';

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Branduri - Administrare LaMiCasa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/account.js" defer></script>
    <script src="/js/admin/brands.js" defer></script>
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

        <?php require __DIR__ . '/../../components/admin-menu.php'; ?>

        <section class="min-w-0 flex-1">

            <h2 class="mb-6 font-condensed text-2xl font-bold">
                Branduri
            </h2>

            <!-- Formular pentru adaugare si editare -->
            <form id="brand-form"
                enctype="multipart/form-data"
                class="mb-8 space-y-4 rounded-lg border border-gray-200 p-5">

                <h3 id="form-title" class="font-condensed text-lg font-bold">
                    Adaugă brand
                </h3>

                <input type="hidden" name="brand_id">

                <div>
                    <label for="brand-name" class="mb-2 block text-sm">
                        Denumire *
                    </label>

                    <input
                        type="text"
                        id="brand-name"
                        name="name"
                        maxlength="150"
                        required
                        class="w-full rounded border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label for="brand-slug" class="mb-2 block text-sm">
                        Slug *
                    </label>

                    <input
                        type="text"
                        id="brand-slug"
                        name="slug"
                        maxlength="150"
                        pattern="[a-z0-9]+(-[a-z0-9]+)*"
                        placeholder="denumirea-brandului"
                        required
                        class="w-full rounded border border-gray-300 px-3 py-2">
                </div>

                <div>
                    <label for="brand-logo" class="mb-2 block text-sm">
                        Logo
                    </label>

                    <!-- Logoul existent -->
                    <img
                        id="current-logo"
                        alt="Logo brand"
                        class="mb-3 hidden h-20 w-32 object-contain">

                    <input type="hidden" name="remove_logo" value="0">

                    <button
                        type="button"
                        id="remove-logo-btn"
                        class="mb-3 hidden cursor-pointer text-sm text-red-600 hover:underline">

                        <i class="fa-solid fa-trash"></i>
                        Elimină logoul

                    </button>

                    <input
                        type="file"
                        id="brand-logo"
                        name="logo"
                        accept="image/*"
                        class="w-full cursor-pointer rounded border border-gray-300 p-2 text-sm">
                </div>

                <div class="flex flex-wrap gap-3">

                    <button
                        type="submit"
                        id="save-brand-btn"
                        class="cursor-pointer rounded bg-[#84b735] px-5 py-2.5 text-sm font-medium text-white hover:bg-lime-700">
                        Adaugă brand
                    </button>

                    <button
                        type="button"
                        id="cancel-brand-btn"
                        class="hidden cursor-pointer rounded border border-gray-300 px-5 py-2.5 text-sm hover:bg-gray-100">
                        Anulează
                    </button>

                </div>

                <p id="brand-message" class="hidden text-sm"></p>

            </form>

            <!-- Lista brandurilor -->
            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Logo</th>
                            <th class="p-3">Denumire</th>
                            <th class="p-3">Slug</th>
                            <th class="p-3">Acțiuni</th>
                        </tr>
                    </thead>

                    <tbody id="brands-list"></tbody>

                </table>

            </div>
        </section>

    </main>

</body>

</html>