const brandForm = document.querySelector("#brand-form");
const brandsList = document.querySelector("#brands-list");
const brandMessage = document.querySelector("#brand-message");

const formTitle = document.querySelector("#form-title");
const saveBrandBtn = document.querySelector("#save-brand-btn");
const cancelBrandBtn = document.querySelector("#cancel-brand-btn");

const currentLogo = document.querySelector("#current-logo");
const removeLogoBtn = document.querySelector("#remove-logo-btn");


// Afisarea mesajelor de succes sau eroare.
function showMessage(message, success) {

    brandMessage.textContent = message;

    brandMessage.classList.remove(
        "hidden",
        "text-red-600",
        "text-green-600"
    );

    if (success) {
        brandMessage.classList.add("text-green-600");
    } else {
        brandMessage.classList.add("text-red-600");
    }
}


// Afisarea brandurilor.
async function loadBrands() {

    const res = await fetch("/index.php/brands");
    const data = await res.json();

    if (!data.success) {

        showMessage(data.message, false);

        return;
    }

    brandsList.innerHTML = "";

    for (const brand of data.brands) {

        const row = document.createElement("tr");

        row.className = "border-b border-gray-200";

        row.innerHTML = `
            <td class="p-3">${brand.id}</td>

            <td class="p-3 brand-logo"></td>

            <td class="p-3 brand-name"></td>

            <td class="p-3 brand-slug"></td>

            <td class="p-3">

                <div class="flex flex-wrap gap-3">

                    <button type="button"
                        class="edit-btn cursor-pointer whitespace-nowrap text-blue-600">

                        <i class="fa-solid fa-pen"></i>
                        Editează

                    </button>

                    <button type="button"
                        class="delete-btn cursor-pointer whitespace-nowrap text-red-600">

                        <i class="fa-solid fa-trash"></i>
                        Șterge

                    </button>

                </div>

            </td>
        `;

        row.querySelector(".brand-name").textContent =
            brand.name;

        row.querySelector(".brand-slug").textContent =
            brand.slug;

        // Afisam logoul brandului in tabel.
        const logoCell = row.querySelector(".brand-logo");

        if (brand.logo) {

            const img = document.createElement("img");

            img.src = brand.logo;
            img.alt = brand.name;

            img.className = "h-12 w-20 object-contain";

            logoCell.appendChild(img);

        } else {

            logoCell.textContent = "—";
        }


        // Editarea brandului selectat.
        row.querySelector(".edit-btn").addEventListener("click", () => {

            resetForm();

            brandForm.brand_id.value = brand.id;
            brandForm.name.value = brand.name;
            brandForm.slug.value = brand.slug;

            formTitle.textContent = "Editează brand";

            saveBrandBtn.textContent = "Salvează modificările";

            cancelBrandBtn.classList.remove("hidden");

            brandMessage.classList.add("hidden");

            // Afisam logoul existent in formular.
            if (brand.logo) {

                currentLogo.src = brand.logo;

                currentLogo.classList.remove("hidden");

                removeLogoBtn.classList.remove("hidden");
            }

            brandForm.scrollIntoView();
        });


        // Stergerea brandului selectat.
        row.querySelector(".delete-btn").addEventListener("click", () => {

            deleteBrand(brand.id, brand.name);

        });

        brandsList.appendChild(row);
    }
}


// Resetarea formularului.
function resetForm() {

    brandForm.reset();

    brandForm.brand_id.value = "";

    brandForm.remove_logo.value = "0";

    formTitle.textContent = "Adaugă brand";

    saveBrandBtn.textContent = "Adaugă brand";

    cancelBrandBtn.classList.add("hidden");

    currentLogo.classList.add("hidden");

    currentLogo.removeAttribute("src");

    removeLogoBtn.classList.add("hidden");
}


// Eliminarea logoului.
removeLogoBtn.addEventListener("click", () => {

    brandForm.remove_logo.value = "1";

    currentLogo.classList.add("hidden");

    removeLogoBtn.classList.add("hidden");
});


// Anularea editarii.
cancelBrandBtn.addEventListener("click", () => {

    resetForm();

    brandMessage.classList.add("hidden");
});


// Adaugarea sau editarea unui brand.
brandForm.addEventListener("submit", async (e) => {

    e.preventDefault();

    const id = brandForm.brand_id.value;

    const formData = new FormData(brandForm);

    // Alegem endpointul in functie de operatie.
    let url = "/index.php/brands";

    if (id) {
        url += "/" + id;
    }

    const res = await fetch(url, {

        method: "POST",

        body: formData
    });

    const data = await res.json();

    showMessage(data.message, data.success);

    if (data.success) {

        resetForm();

        await loadBrands();
    }
});


// Stergerea unui brand.
async function deleteBrand(id, name) {

    // Cerem confirmarea administratorului.
    const confirmed = confirm(
        `Sigur dorești să ștergi brandul "${name}"?`
    );

    if (!confirmed) {
        return;
    }

    const res = await fetch("/index.php/brands/" + id, {

        method: "DELETE"
    });

    const data = await res.json();

    showMessage(data.message, data.success);

    if (data.success) {

        resetForm();

        await loadBrands();
    }

    brandForm.scrollIntoView();
}


// Initializarea paginii.
resetForm();
loadBrands();