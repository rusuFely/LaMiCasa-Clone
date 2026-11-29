<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Branduri - LaMiCasa</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/brands.js" defer></script>
    <script src="/js/back-to-top.js" defer></script>
</head>

<body class="font-sans text-gray-800">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <main class="mx-auto min-h-screen max-w-275 px-4 py-8">

        <!-- Breadcrumb -->
        <nav class="mb-6 flex items-center gap-2 text-sm text-gray-500">

            <a href="/pages/index.php"
                class="hover:text-orange-500">
                Pagina principală
            </a>

            <i class="fa-solid fa-chevron-right text-[10px]"></i>

            <span>Branduri</span>

        </nav>

        <!-- Titlul paginii -->
        <h1 class="mb-8 font-condensed text-3xl font-bold">
            Branduri
        </h1>

        <!-- Mesaj de incarcare sau eroare -->
        <p id="brands-message" class="mb-5 text-sm text-gray-500">
            Se încarcă brandurile...
        </p>

        <!-- Lista brandurilor -->
        <div
            id="brands-grid"
            class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
        </div>

    </main>

    <?php require __DIR__ . '/../components/footer.php'; ?>

    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>