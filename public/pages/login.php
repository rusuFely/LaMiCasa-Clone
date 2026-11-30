<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autentificare - LaMiCasa</title>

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
    <script src="/js/login.js" defer></script>
</head>

<body class="bg-white font-sans">

    <!-- Header -->
    <?php require __DIR__ . '/../components/header.php'; ?>

    <!-- Titlul paginii -->
    <div class="hidden bg-[#f5f5f5] py-4 text-center md:block">
        <h1 class="font-condensed text-xl font-semibold">
            CONTUL MEU
        </h1>
    </div>

    <!-- Conținut principal -->
    <main class="mx-auto max-w-233 px-4 py-8 md:py-9">

        <div class="grid grid-cols-1 md:grid-cols-2">

            <!-- Coloana stângă: Autentificare -->
            <section class="md:border-r md:border-gray-200 md:pr-9">

                <h2 class="mb-5 font-condensed text-2xl font-semibold">
                    AUTENTIFICARE
                </h2>

                <form id="login-form" class="space-y-5">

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
                            autocomplete="email"
                            required
                            class="h-9.5 w-full border border-gray-200 px-3 text-sm focus:border-orange-500 focus:outline-none">
                    </div>

                    <!-- Parolă -->
                    <div>
                        <label for="password" class="mb-2 block text-sm">
                            Parolă
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            class="h-9.5 w-full border border-gray-200 px-3 text-sm focus:border-orange-500 focus:outline-none">
                    </div>

                    <!-- Mesaj de eroare -->
                    <p id="auth-message" class="hidden text-sm text-red-600"></p>

                    <!-- Buton autentificare -->
                    <button
                        type="submit"
                        class="h-9.5 w-full cursor-pointer rounded bg-[#84b735] font-condensed text-sm font-bold text-white hover:bg-lime-700">
                        LOGARE
                    </button>

                </form>

            </section>

            <!-- Separator mobil -->
            <div class="my-8 flex items-center gap-4 md:hidden">
                <div class="h-px flex-1 bg-gray-200"></div>
                <span class="text-xs font-semibold">SAU</span>
                <div class="h-px flex-1 bg-gray-200"></div>
            </div>

            <!-- Coloana dreaptă: Înregistrare -->
            <section class="text-center md:pl-9">

                <h2 class="mb-5 font-condensed text-2xl font-semibold">
                    ÎNREGISTRARE
                </h2>

                <p class="text-sm leading-5">
                    Înregistrarea pe acest site vă permite să accesați
                    starea și istoricul comenzilor dumneavoastră.
                    Trebuie doar să completați câmpurile de mai jos,
                    iar noi vă vom crea un cont nou în cel mai scurt timp.
                    Vă vom solicita doar informațiile necesare pentru
                    a face procesul de cumpărare mai rapid și mai ușor.
                </p>

                <a href="/pages/register.php"
                    class="mt-5 inline-block rounded bg-gray-100 px-5 py-2.5 font-condensed text-sm font-medium hover:bg-gray-200">
                    ÎNREGISTRARE
                </a>

            </section>

        </div>

    </main>

    <!-- Footer -->
    <?php require __DIR__ . '/../components/footer.php'; ?>

    <!-- Navigare mobilă -->
    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

    <div class="h-16 lg:hidden"></div>

</body>

</html>