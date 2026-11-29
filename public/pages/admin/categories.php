<?php

require_once __DIR__ . '/auth.php';

$activePage = 'categories';

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Categorii - Administrare</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/account.js" defer></script>
    <script src="/js/admin/categories.js" defer></script>
</head>

<body class="font-sans">

    <!-- Titlul panoului de administrare -->
    <section class="bg-gray-100 px-4 py-8 text-center">
        <h1 class="font-condensed text-3xl font-bold">
            PANOU DE ADMINISTRARE
        </h1>

        <p class="mt-2 text-gray-600">
            <?= htmlspecialchars($admin['name']) ?>
        </p>
    </section>

    <main class="mx-auto flex min-h-screen max-w-275 flex-col gap-7 px-4 py-10 lg:flex-row">

        <!-- Meniul administratorului -->
        <?php require __DIR__ . '/../../components/admin-menu.php'; ?>

        <section class="min-w-0 flex-1">

            <h2 class="mb-6 text-2xl font-bold">
                Categorii
            </h2>

            <!-- Formular pentru adaugare si editare -->
            <form id="category-form"
                class="mb-8 space-y-4 rounded-lg border border-gray-200 p-5">

                <h3 id="form-title" class="text-xl font-semibold">
                    Adaugă categorie
                </h3>

                <input type="hidden" name="category_id">

                <!-- Denumire -->
                <div>
                    <label for="name" class="mb-1 block font-medium">
                        Denumire *
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="150"
                        required
                        class="w-full rounded border border-gray-300 px-3 py-2">
                </div>

                <!-- Slug -->
                <div>
                    <label for="slug" class="mb-1 block font-medium">
                        Slug *
                    </label>

                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        maxlength="150"
                        pattern="[a-z0-9]+(-[a-z0-9]+)*"
                        placeholder="igiena-personala"
                        required
                        class="w-full rounded border border-gray-300 px-3 py-2">
                </div>

                <!-- Categoria parinte -->
                <div>
                    <label for="parent-id" class="mb-1 block font-medium">
                        Categorie părinte
                    </label>

                    <select
                        id="parent-id"
                        name="parent_id"
                        class="w-full rounded border border-gray-300 px-3 py-2">

                        <option value="">
                            Fără categorie părinte
                        </option>

                    </select>
                </div>

                <!-- Categorie recomandata -->
                <label class="flex cursor-pointer items-center gap-2">

                    <input
                        type="checkbox"
                        name="is_featured"
                        value="1"
                        class="h-4 w-4 accent-[#84b735]">

                    Categorie recomandată

                </label>

                <!-- Butoane -->
                <div class="flex flex-wrap gap-3">

                    <button
                        type="submit"
                        id="save-category-btn"
                        class="cursor-pointer rounded bg-[#84b735] px-5 py-2 font-medium text-white hover:bg-[#72a02d]">

                        Adaugă categorie

                    </button>

                    <button
                        type="button"
                        id="cancel-category-btn"
                        class="hidden cursor-pointer rounded bg-gray-200 px-5 py-2 hover:bg-gray-300">

                        Anulează

                    </button>

                </div>

                <p id="category-message" class="hidden text-sm"></p>

            </form>

            <!-- Lista categoriilor -->
            <div class="overflow-x-auto">

                <table class="w-full border-collapse text-left text-sm">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Denumire</th>
                            <th class="p-3">Slug</th>
                            <th class="p-3">Categorie părinte</th>
                            <th class="p-3">Recomandată</th>
                            <th class="p-3">Acțiuni</th>
                        </tr>
                    </thead>

                    <tbody id="categories-list"></tbody>

                </table>

            </div>

        </section>

    </main>

</body>

</html>