<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ro" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Branduri - LaMiCasa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/brands.js" defer></script>
    <script src="/js/back-to-top.js" defer></script>
</head>

<body class="font-sans text-gray-900">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>

        <!-- Titlul paginii -->
        <section class="bg-gray-100 px-4 py-5 text-center">

            <h1 class="font-condensed text-xl font-bold">
                BRANDURI
            </h1>

        </section>

        <section class="mx-auto min-h-96 max-w-275 px-4 py-10">

            <!-- Filtrarea alfabetica -->
            <div
                id="brands-filter"
                class="mb-8 flex flex-wrap justify-center gap-2">
            </div>

            <!-- Mesaj de incarcare sau eroare -->
            <p id="brands-message" class="mb-5 text-sm text-gray-500">
                Se încarcă brandurile...
            </p>

            <!-- Lista brandurilor -->
            <div
                id="brands-grid"
                class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
            </div>

        </section>
        <?php require __DIR__ . '/../components/contacts.php'; ?>
    </main>
    <?php require __DIR__ . '/../components/footer.php'; ?>

    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>