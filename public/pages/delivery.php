<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Livrare și achitarea - LaMiCasa</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&family=Roboto+Condensed:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/css/output.css">

    <script src="/js/header.js" defer></script>
    <script src="/js/back-to-top.js" defer></script>
</head>

<body class="font-sans text-gray-900">

    <?php require __DIR__ . '/../components/header.php'; ?>

    <main>

        <!-- Titlul paginii -->
        <section class="bg-gray-100 px-4 py-5 text-center">

            <h1 class="font-condensed text-xl font-bold">
                LIVRARE ȘI ACHITAREA
            </h1>

        </section>

        <!-- Continutul paginii -->
        <section class="mx-auto max-w-275 px-4 py-10 text-sm leading-relaxed">

            <div class="max-w-2xl space-y-5">

                <h2 class="font-condensed text-base font-bold">
                    LIVRAREA:
                </h2>

                <p>
                    La moment livrarea este posibilă doar în mun. Chișinău.
                    În scurt timp vom întreprinde toate măsurile necesare
                    pentru a face posibilă livrarea pe întreg teritoriul
                    Republicii Moldova.
                </p>

                <ul class="list-disc space-y-3 pl-5">

                    <li>
                        <strong>Comanda minimă 250,00 lei</strong>
                    </li>

                    <li>
                        Pentru comenzile mai mari de 399 lei –
                        <strong>livrarea gratuită.</strong>
                    </li>

                    <li>
                        Pentru comenzile de pana la 399 lei inclusiv –
                        <strong>livrarea contra cost 40 lei.</strong>
                    </li>

                </ul>

                <div>
                    <p>
                        Termen de livrare 24 – 48 ore din momentul
                        confirmării comenzii.
                    </p>

                    <p>
                        Livrarea se efectuează de luni până vineri,
                        orele 09:00 – 17:00.
                    </p>
                </div>

                <h2 class="font-condensed text-base font-bold">
                    ACHITAREA:
                </h2>

                <ul class="list-disc space-y-3 pl-5">

                    <li>

                        <strong>Numerar la livrare</strong>

                        <p class="italic">
                            Curierul livrează comanda la adresa indicată
                            și dvs. achitați comanda în numerar curierului.
                        </p>

                    </li>

                    <li>

                        <strong>Plata pe site, prin carduri bancare</strong>

                        <p class="italic">
                            Achitarea o faceți online, după care curierul
                            va livra comanda la adresa indicată.
                        </p>

                    </li>

                </ul>

            </div>

        </section>
        <!-- Înapoi sus -->
        <button type="button" id="back-to-top" aria-label="Înapoi sus" class="fixed bottom-20 right-4 z-30 hidden h-11 w-11 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-600 shadow-md transition-colors hover:bg-orange-500 hover:text-white focus-visible:outline-2 focus-visible:outline-orange-500 lg:bottom-5">
            <i class="fa-solid fa-chevron-up"></i>
        </button>

        <?php require __DIR__ . '/../components/contacts.php'; ?>
    </main>
    <?php require __DIR__ . '/../components/footer.php'; ?>

    <?php require __DIR__ . '/../components/bottom-nav.php'; ?>

</body>

</html>