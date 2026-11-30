<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Despre noi - LaMiCasa</title>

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
                DESPRE NOI
            </h1>

        </section>

        <!-- Continutul paginii -->
        <section class="mx-auto max-w-275 space-y-5 px-4 py-10 text-sm leading-relaxed lg:py-16">

            <p>
                LaMiCasa este un magazin online din Republica Moldova
                activ din 2024, specializat pe produse pentru casă și
                produse pentru igienă. Aici găsești peste 1000 de produse
                de la cele mai renumite branduri (Colgate, Palmolive,
                Fairy, Finish, Tesori d’Oriente, Dove, Cif etc.),
                produse de calitate la preț de distribuitor.
                Comenzile sunt procesate de o echipă locală din Chișinău.
            </p>

            <p>
                LaMiCasa este un magazin online care vine mai aproape
                de tine cu cele mai utile și practice soluții de curățare,
                cu ajutorul cărora casa ta va avea un aspect proaspăt
                și curat, iar atmosfera din ea va fi una care va aduce
                lumină și liniște interioară.
            </p>

            <p>
                Suntem la un click distanță pentru a oferi tot de ce ai
                nevoie pentru a menține curățenia, prospețimea și
                confortul din casa ta. Avem o gamă largă de produse
                care nu doar vor ușura procesul de îngrijire a locuinței,
                dar îl vor transforma într-o activitate care aduce plăcere.
            </p>

            <h2 class="font-bold">
                În magazinul nostru puteți găsi următoarele categorii de produse:
            </h2>

            <ul class="list-disc space-y-3 pl-5">

                <li>
                    Produse de igienă personală – gel de duș, săpun,
                    gel pentru igiena intimă, șampon, balsam;
                </li>

                <li>
                    Produse pentru igiena copiilor – gel de duș,
                    ulei pentru masaj, scutece;
                </li>

                <li>
                    Produse pentru igiena orală – pastă de dinți,
                    periuță de dinți, apă de gură;
                </li>

                <li>
                    Produse pentru și după ras – spumă și gel de ras,
                    after shave, aparat pentru ras;
                </li>

                <li>
                    Produse pentru bucătărie – degresanți, detergent
                    pentru vase, bureți, folii și pungi alimentare;
                </li>

                <li>
                    Produse pentru casă – lavete, detergenți universali,
                    soluții de îngrijire a mobilei și a băilor,
                    saci menajeri, odorizante, produse din hârtie;
                </li>

                <li>
                    Produse pentru întreținerea rufelor – detergent,
                    clătitor pentru rufe, aditivi, înălbitor.
                </li>

            </ul>

            <h2 class="font-bold">
                Plasarea comenzii este un proces simplu:
            </h2>

            <ol class="list-decimal space-y-3 pl-5">

                <li>
                    Alege produsul dorit, indică cantitatea pe care
                    dorești să o comanzi și adaugă produsul în coș;
                </li>

                <li>
                    După ce ai adăugat toate produsele dorite,
                    mergi la coș și procesează comanda;
                </li>

                <li>
                    Completează datele pentru livrare;
                </li>

                <li>
                    Alege metoda de achitare;
                </li>

                <li>
                    Plasează comanda și noi o vom livra cu drag.
                </li>

            </ol>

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