const brandsGrid = document.querySelector("#brands-grid");
const brandsMessage = document.querySelector("#brands-message");
const brandsFilter = document.querySelector("#brands-filter");

// Lista tuturor brandurilor.
let brands = [];


// Incarcarea brandurilor din API.
async function loadBrands() {

    try {

        const res = await fetch("/index.php/brands");
        const data = await res.json();

        if (!data.success) {

            brandsMessage.textContent = data.message;

            return;
        }

        brands = data.brands;

        // Sortam brandurile alfabetic.
        brands.sort((a, b) => a.name.localeCompare(b.name, "ro"));

        showFilters("Toate");
        showBrands("Toate");

    } catch (error) {

        brandsMessage.textContent =
            "Nu s-au putut încărca brandurile.";

        brandsMessage.classList.add("text-red-600");

        console.error(error);
    }
}


// Afisarea butoanelor pentru filtrare.
function showFilters(selectedLetter) {

    brandsFilter.innerHTML = "";

    const letters = ["Toate"];

    // Obtinem prima litera a fiecarui brand.
    for (const brand of brands) {

        const letter = brand.name.charAt(0).toUpperCase();

        // Adaugam litera doar daca nu exista deja.
        if (!letters.includes(letter)) {

            letters.push(letter);
        }
    }

    // Cream butoanele.
    for (const letter of letters) {

        const button = document.createElement("button");

        button.type = "button";

        button.textContent = letter;

        button.className =
            "min-w-9 cursor-pointer rounded border border-gray-300 px-3 py-2 text-sm hover:border-orange-500";

        // Evidentiem filtrul selectat.
        if (letter === selectedLetter) {

            button.classList.add(
                "bg-orange-500",
                "text-white",
                "border-orange-500"
            );
        }

        // Filtram brandurile la click.
        button.addEventListener("click", () => {

            showFilters(letter);
            showBrands(letter);
        });

        brandsFilter.appendChild(button);
    }
}


// Afisarea brandurilor.
function showBrands(letter) {

    brandsGrid.innerHTML = "";

    let filteredBrands = brands;

    // Filtram doar daca nu este selectat butonul Toate.
    if (letter !== "Toate") {

        filteredBrands = brands.filter(brand =>

            brand.name.charAt(0).toUpperCase() === letter

        );
    }

    // Verificam daca exista branduri.
    if (filteredBrands.length === 0) {

        brandsMessage.textContent = "Nu există branduri.";

        brandsMessage.classList.remove("hidden");

        return;
    }

    brandsMessage.classList.add("hidden");

    // Cream cardurile.
    for (const brand of filteredBrands) {

        const card = document.createElement("div");

        card.className =
            "flex flex-col items-center justify-center gap-4 rounded-lg border border-gray-200 bg-white p-5 text-center hover:border-orange-500";

        // Containerul pentru logo.
        const logoContainer = document.createElement("div");

        logoContainer.className =
            "flex h-24 w-full items-center justify-center";

        if (brand.logo) {

            const img = document.createElement("img");

            img.src = brand.logo;
            img.alt = brand.name;
            img.loading = "lazy";

            img.className = "h-full w-full object-contain";

            logoContainer.appendChild(img);

        } else {

            const icon = document.createElement("i");

            icon.className =
                "fa-solid fa-tag text-3xl text-gray-300";

            logoContainer.appendChild(icon);
        }

        // Denumirea brandului.
        const name = document.createElement("h2");

        name.textContent = brand.name;

        name.className = "font-condensed text-base font-medium";

        card.appendChild(logoContainer);
        card.appendChild(name);

        brandsGrid.appendChild(card);
    }
}


// Initializarea paginii.
loadBrands();