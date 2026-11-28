<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /pages/login.php');
    exit;
}

$activePage = 'address';
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adresă - LaMiCasa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&family=Roboto+Condensed:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/account.js" defer></script>
    <script src="/js/address.js" defer></script>
</head>

<body class="bg-white font-sans">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <!-- Titlul paginii -->
    <div class="bg-gray-100 py-4 text-center">
        <h1 class="font-condensed text-xl font-bold">
            CONTUL MEU
        </h1>
    </div>

    <main class="mx-auto flex min-h-100 max-w-275 flex-col gap-7 px-4 py-10 lg:flex-row">

        <!-- Meniu lateral -->
        <?php require __DIR__ . '/../components/account-menu.php'; ?>

        <section class="min-w-0 flex-1">

            <!-- Adresa salvată -->
            <div id="address-details">

                <p class="mb-7 text-sm text-gray-600">
                    Adresa următoare va fi utilizată la finalizarea comenzii.
                </p>

                <h2 class="mb-3 font-condensed text-xl font-bold">
                    ADRESĂ DE FACTURARE
                </h2>

                <button
                    type="button"
                    id="edit-address-btn"
                    disabled
                    class="mb-4 cursor-pointer text-sm font-medium text-[#84b735] hover:underline disabled:opacity-50">

                    <i class="fa-solid fa-pen-to-square"></i>
                    <span id="edit-address-text">ADAUGĂ ADRESA</span>

                </button>

                <p
                    id="address-info"
                    class="whitespace-pre-line text-sm leading-6 text-gray-600 italic">
                    Se încarcă adresa...
                </p>

            </div>

            <!-- Formularul adresei -->
            <form id="address-form" class="hidden space-y-5">

                <h2 class="font-condensed text-xl font-bold">
                    ADRESĂ DE FACTURARE
                </h2>

                <!-- Țara -->
                <div>
                    <label class="mb-2 block text-sm">Țară</label>

                    <p class="text-sm font-semibold">
                        Republica Moldova
                    </p>
                </div>

                <!-- Raion -->
                <div>
                    <label for="region" class="mb-2 block text-sm">
                        Raion / Municipiu
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="region"
                        name="region"
                        maxlength="100"
                        required
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Localitate -->
                <div>
                    <label for="city" class="mb-2 block text-sm">
                        Localitate <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="city"
                        name="city"
                        maxlength="100"
                        required
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Stradă -->
                <div>
                    <label for="street" class="mb-2 block text-sm">
                        Adresă <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="street"
                        name="street"
                        maxlength="255"
                        placeholder="Strada, numărul casei, apartamentul"
                        required
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Cod poștal -->
                <div>
                    <label for="postal-code" class="mb-2 block text-sm">
                        Cod poștal <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="postal-code"
                        name="postal_code"
                        placeholder="MD-XXXX"
                        pattern="MD-[0-9]{4}"
                        maxlength="7"
                        title="Introduceți codul poștal în formatul MD-XXXX."
                        required
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">

                    <p id="postal-code-message" class="mt-2 hidden text-xs text-orange-600">
                        Adresa a fost modificată. Introduceți codul poștal corespunzător.
                    </p>
                </div>

                <!-- Butoane -->
                <div class="flex flex-wrap gap-3">

                    <button
                        type="submit"
                        class="cursor-pointer rounded bg-[#84b735] px-5 py-3 font-condensed text-sm font-bold text-white hover:bg-lime-700">
                        SALVEAZĂ ADRESA
                    </button>

                    <button
                        type="button"
                        id="cancel-address-btn"
                        class="cursor-pointer rounded bg-gray-100 px-5 py-3 font-condensed text-sm font-bold hover:bg-gray-200">
                        ANULEAZĂ
                    </button>

                </div>

            </form>

            <!-- Mesaj de succes sau eroare -->
            <p id="address-message" class="mt-4 hidden text-sm"></p>

        </section>

    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>

    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

    <div class="h-16 lg:hidden"></div>

</body>

</html>