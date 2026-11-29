const brandsGrid = document.querySelector("#brands-grid");
const brandsMessage = document.querySelector("#brands-message");

// Obtinem si afisam toate brandurile.
async function loadBrands() {

    try {

        const res = await fetch("/index.php/brands");
        const data = await res.json();

        if (!data.success) {
            brandsMessage.textContent = data.message;
            return;
        }

        const brands = data.brands;

        // Sortam brandurile in ordine alfabetica.
        brands.sort((a, b) => a.name.localeCompare(b.name, "ro"));

        // Verificam daca exista branduri.
        if (brands.length === 0) {
            brandsMessage.textContent = "Nu există branduri.";
            return;
        }

        brandsMessage.classList.add("hidden");

        brandsGrid.innerHTML = "";

        // Cream cate un card pentru fiecare brand.
        for (const brand of brands) {

            const card = document.createElement("div");

            card.className =
                "flex flex-col items-center justify-center gap-4 rounded-lg border border-gray-200 bg-white p-5 text-center transition-colors hover:border-orange-500";

            // Containerul pentru logo.
            const logoContainer = document.createElement("div");

            logoContainer.className =
                "flex h-24 w-full items-center justify-center";

            // Afisam logoul daca exista.
            if (brand.logo) {

                const img = document.createElement("img");

                img.src = brand.logo;
                img.alt = brand.name;
                img.loading = "lazy";

                img.className =
                    "h-full w-full object-contain";

                logoContainer.appendChild(img);

            } else {

                // Afisam o pictograma daca brandul nu are logo.
                const icon = document.createElement("i");

                icon.className =
                    "fa-solid fa-tag text-3xl text-gray-300";

                logoContainer.appendChild(icon);
            }

            // Denumirea brandului.
            const name = document.createElement("h2");

            name.textContent = brand.name;

            name.className =
                "font-condensed text-base font-medium";

            // Adaugam elementele in card.
            card.appendChild(logoContainer);
            card.appendChild(name);

            // Adaugam cardul in pagina.
            brandsGrid.appendChild(card);
        }

    } catch (error) {

        brandsMessage.textContent =
            "Nu s-au putut încărca brandurile.";

        brandsMessage.classList.add("text-red-600");

        console.error(error);
    }
}

// Incarcam brandurile la deschiderea paginii.
loadBrands();