<?php
session_start();

// Verificăm dacă utilizatorul este autentificat
if (!isset($_SESSION['user_id'])) {
    header('Location: /pages/login.php');
    exit;
}

$activePage = 'account';
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contul meu - LaMiCasa</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700;800&family=Roboto+Condensed:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="/css/output.css">

    <!-- JavaScript -->
    <script src="/js/header.js" defer></script>
    <script src="/js/account.js" defer></script>
</head>

<body class="bg-white font-sans">

    <!-- Header -->
    <?php require __DIR__ . '/../components/header.php'; ?>

    <!-- Titlul paginii -->
    <div class="bg-gray-100 py-4 text-center">
        <h1 class="font-condensed text-xl font-bold">
            CONTUL MEU
        </h1>
    </div>

    <!-- Conținut principal -->
    <main class="mx-auto flex max-w-[1100px] flex-col gap-7 px-4 py-10 lg:flex-row">

        <!-- Meniu lateral -->
        <?php require __DIR__ . '/../components/account-menu.php'; ?>

        <!-- Detalii cont -->
        <section class="min-w-0 flex-1">

            <form id="account-form" class="space-y-5">

                <!-- Nume -->
                <div>
                    <label for="name" class="mb-2 block text-sm">
                        Nume utilizator
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        maxlength="100"
                        pattern="\p{Lu}.*"
                        title="Numele trebuie să înceapă cu o literă mare."
                        required
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="mb-2 block text-sm">
                        Adresă email
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="255"
                        required
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Telefon -->
                <div>
                    <label for="phone" class="mb-2 block text-sm">
                        Telefon
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        maxlength="30"
                        class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Schimbare parolă -->
                <fieldset class="space-y-5 rounded-2xl border border-gray-200 p-5 md:p-9">

                    <legend class="px-3 font-condensed text-xl font-semibold">
                        SCHIMBARE PAROLĂ
                    </legend>

                    <!-- Parola actuală -->
                    <div>
                        <label for="current-password" class="mb-2 block text-sm">
                            Parola actuală (lasă gol dacă nu vrei s-o schimbi)
                        </label>

                        <input
                            type="password"
                            id="current-password"
                            name="current_password"
                            autocomplete="current-password"
                            class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                    </div>

                    <!-- Parola nouă -->
                    <div>
                        <label for="new-password" class="mb-2 block text-sm">
                            Parolă nouă (lasă gol pentru a păstra parola actuală)
                        </label>

                        <input
                            type="password"
                            id="new-password"
                            name="new_password"
                            autocomplete="new-password"
                            minlength="8"
                            class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                    </div>

                    <!-- Confirmare parolă -->
                    <div>
                        <label for="confirm-password" class="mb-2 block text-sm">
                            Confirmă parola nouă
                        </label>

                        <input
                            type="password"
                            id="confirm-password"
                            name="confirm_password"
                            autocomplete="new-password"
                            minlength="8"
                            class="h-10 w-full border border-gray-300 px-3 text-sm focus:border-orange-500 focus:outline-none">
                    </div>

                </fieldset>

                <!-- Mesaj -->
                <p id="account-message" class="hidden text-sm"></p>

                <!-- Salvare -->
                <button
                    type="submit"
                    class="cursor-pointer rounded bg-[#84b735] px-5 py-3 font-condensed text-sm font-bold text-white hover:bg-lime-700">
                    SALVEAZĂ MODIFICĂRILE
                </button>

            </form>

        </section>

    </main>

    <!-- Footer -->
    <?php require __DIR__ . '/../components/footer.php'; ?>

    <!-- Navigare mobilă -->
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

    <div class="h-16 lg:hidden"></div>

</body>

</html>