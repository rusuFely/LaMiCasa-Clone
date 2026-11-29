const categoryForm = document.querySelector("#category-form");
const categoriesList = document.querySelector("#categories-list");
const categoryMessage = document.querySelector("#category-message");

const formTitle = document.querySelector("#form-title");
const saveCategoryBtn = document.querySelector("#save-category-btn");
const cancelCategoryBtn = document.querySelector("#cancel-category-btn");

const parentSelect = document.querySelector("#parent-id");

let categories = [];


// Obtinem toate categoriile din API.
async function loadCategories() {

    const res = await fetch("/index.php/categories");
    const data = await res.json();

    if (!data.success) {
        categoryMessage.textContent = data.message;

        categoryMessage.classList.remove(
            "hidden",
            "text-green-600"
        );

        categoryMessage.classList.add("text-red-600");

        return;
    }

    categories = data.categories;

    loadParentOptions();

    categoriesList.innerHTML = "";

    for (const category of categories) {

        // Cautam categoria parinte.
        const parent = categories.find(
            item => Number(item.id) === Number(category.parent_id)
        );

        const row = document.createElement("tr");

        row.className = "border-b border-gray-200";

        row.innerHTML = `
            <td class="p-3">${category.id}</td>
            <td class="p-3 category-name"></td>
            <td class="p-3 category-slug"></td>
            <td class="p-3 category-parent"></td>
            <td class="p-3 category-featured"></td>

            <td class="p-3">
                <div class="flex flex-wrap gap-3">

                    <button
                        type="button"
                        class="edit-btn cursor-pointer whitespace-nowrap text-blue-600">

                        <i class="fa-solid fa-pen"></i>
                        Editează

                    </button>

                    <button
                        type="button"
                        class="delete-btn cursor-pointer whitespace-nowrap text-red-600">

                        <i class="fa-solid fa-trash"></i>
                        Șterge

                    </button>

                </div>
            </td>
        `;

        row.querySelector(".category-name").textContent =
            category.name;

        row.querySelector(".category-slug").textContent =
            category.slug;

        row.querySelector(".category-parent").textContent =
            parent ? parent.name : "—";

        row.querySelector(".category-featured").textContent =
            Number(category.is_featured) === 1 ? "Da" : "Nu";


        // Completam formularul pentru editare.
        row.querySelector(".edit-btn").addEventListener("click", () => {

            categoryForm.category_id.value = category.id;

            categoryForm.name.value = category.name;

            categoryForm.slug.value = category.slug;

            loadParentOptions(category.id);

            parentSelect.value = category.parent_id ?? "";

            categoryForm.is_featured.checked =
                Number(category.is_featured) === 1;

            formTitle.textContent = "Editează categorie";

            saveCategoryBtn.textContent = "Salvează modificările";

            cancelCategoryBtn.classList.remove("hidden");

            categoryMessage.classList.add("hidden");

            categoryForm.scrollIntoView();

        });


        // Stergem categoria.
        row.querySelector(".delete-btn").addEventListener("click", () => {

            deleteCategory(category.id, category.name);

        });

        categoriesList.appendChild(row);
    }
}


// Completam lista categoriilor parinte in ordine alfabetica.
function loadParentOptions(excludedId = null) {

    parentSelect.innerHTML = `
        <option value="">Fără categorie părinte</option>
    `;

    // Sortam o copie a listei pentru a pastra
    // ordinea initiala a categoriilor din tabel.
    const sortedCategories = [...categories].sort(
        (a, b) => a.name.localeCompare(b.name, "ro")
    );

    for (const category of sortedCategories) {

        // Categoria nu poate fi propriul parinte.
        if (Number(category.id) === Number(excludedId)) {
            continue;
        }

        const option = document.createElement("option");

        option.value = category.id;

        option.textContent = category.name;

        parentSelect.appendChild(option);
    }
}


// Resetam formularul.
function resetForm() {

    categoryForm.reset();

    categoryForm.category_id.value = "";

    loadParentOptions();

    formTitle.textContent = "Adaugă categorie";

    saveCategoryBtn.textContent = "Adaugă categorie";

    cancelCategoryBtn.classList.add("hidden");
}


// Anulam editarea.
cancelCategoryBtn.addEventListener("click", () => {

    resetForm();

    categoryMessage.classList.add("hidden");

});


// Adaugam sau modificam categoria.
categoryForm.addEventListener("submit", async (e) => {

    e.preventDefault();

    const id = categoryForm.category_id.value;

    const name = categoryForm.name.value.trim();

    const slug = categoryForm.slug.value.trim();

    const parent_id = parentSelect.value
        ? Number(parentSelect.value)
        : null;

    const is_featured = categoryForm.is_featured.checked
        ? 1
        : 0;

    let url = "/index.php/categories";

    // Daca exista ID, modificam categoria.
    if (id) {
        url += "/" + id;
    }

    const res = await fetch(url, {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({
            name,
            slug,
            parent_id,
            is_featured
        })

    });

    const data = await res.json();

    categoryMessage.textContent = data.message;

    categoryMessage.classList.remove(
        "hidden",
        "text-red-600",
        "text-green-600"
    );

    if (data.success) {

        categoryMessage.classList.add("text-green-600");

        resetForm();

        await loadCategories();

    } else {

        categoryMessage.classList.add("text-red-600");

    }

});


// Stergem o categorie.
async function deleteCategory(id, name) {

    // Cerem confirmarea administratorului.
    const confirmed = confirm(
        `Sigur dorești să ștergi categoria "${name}"?`
    );

    if (!confirmed) {
        return;
    }

    const res = await fetch("/index.php/categories/" + id, {

        method: "DELETE"

    });

    const data = await res.json();

    categoryMessage.textContent = data.message;

    categoryMessage.classList.remove(
        "hidden",
        "text-red-600",
        "text-green-600"
    );

    if (data.success) {

        categoryMessage.classList.add("text-green-600");

        resetForm();

        await loadCategories();

    } else {

        categoryMessage.classList.add("text-red-600");

    }

    categoryForm.scrollIntoView();
}


// Incarcam categoriile la deschiderea paginii.
loadCategories();