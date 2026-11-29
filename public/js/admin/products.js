const productsList = document.querySelector("#products-list");
const productsMessage = document.querySelector("#products-message");

const productForm = document.querySelector("#product-form");
const formTitle = document.querySelector("#form-title");

const addProductBtn = document.querySelector("#add-product-btn");
const cancelProductBtn = document.querySelector("#cancel-product-btn");
const saveProductBtn = document.querySelector("#save-product-btn");

const brandSelect = document.querySelector("#product-brand");
const categoriesTree = document.querySelector("#categories-tree");
const selectedCategories = document.querySelector("#selected-categories");

const currentImageContainer = document.querySelector("#current-image-container");
const currentImage = document.querySelector("#current-image");
const removeImageBtn = document.querySelector("#remove-image-btn");

// Lista tuturor categoriilor.
let categories = [];

// Verificam daca brandurile si categoriile au fost incarcate.
let formReady = false;


// Afisarea mesajelor.
function showMessage(message, success = true) {

    productsMessage.textContent = message;

    productsMessage.className = success
        ? "mb-4 text-sm text-green-600"
        : "mb-4 text-sm text-red-600";
}


// Obtinerea produselor.
async function loadProducts() {

    try {

        const res = await fetch("/index.php/products");
        const data = await res.json();

        if (!data.success) {
            showMessage(data.message, false);
            return;
        }

        productsList.innerHTML = "";

        if (data.products.length === 0) {

            productsList.innerHTML = `
                <tr>
                    <td colspan="6" class="p-5 text-center text-gray-500">
                        Nu există produse.
                    </td>
                </tr>
            `;

            return;
        }

        // Afisarea fiecarui produs.
        for (const product of data.products) {

            const row = document.createElement("tr");

            row.className = "border-b border-gray-200";

            row.innerHTML = `
                <td class="p-3">${Number(product.id)}</td>

                <td class="p-3 product-image"></td>

                <td class="p-3 product-name"></td>

                <td class="p-3 product-price"></td>

                <td class="p-3">${Number(product.stock)}</td>

                <td class="p-3">
                    <div class="flex gap-3">

                        <button type="button"
                            class="edit-btn cursor-pointer text-blue-600"
                            aria-label="Editează produsul">

                            <i class="fa-solid fa-pen"></i>

                        </button>

                        <button type="button"
                            class="delete-btn cursor-pointer text-red-600"
                            aria-label="Șterge produsul">

                            <i class="fa-solid fa-trash"></i>

                        </button>

                    </div>
                </td>
            `;

            // Denumirea produsului.
            row.querySelector(".product-name").textContent =
                product.name;

            // Pretul produsului.
            const priceCell = row.querySelector(".product-price");

            if (product.sale_price !== null) {

                priceCell.innerHTML = `
                    <span class="block text-xs text-gray-400 line-through">
                        ${Number(product.price).toFixed(2)} lei
                    </span>

                    <span class="font-medium text-orange-500">
                        ${Number(product.sale_price).toFixed(2)} lei
                    </span>
                `;

            } else {

                priceCell.textContent =
                    Number(product.price).toFixed(2) + " lei";
            }

            // Imaginea produsului.
            if (product.image_path) {

                const image = document.createElement("img");

                image.src = product.image_path;
                image.alt = product.name;

                image.className = "h-14 w-14 object-contain";

                row.querySelector(".product-image").appendChild(image);

            } else {

                row.querySelector(".product-image").textContent = "—";
            }

            // Buton editare.
            row.querySelector(".edit-btn")
                .addEventListener("click", () => {
                    editProduct(product.id);
                });

            // Buton stergere.
            row.querySelector(".delete-btn")
                .addEventListener("click", () => {
                    deleteProduct(product.id, product.name);
                });

            productsList.appendChild(row);
        }

    } catch (error) {

        showMessage("Nu s-au putut încărca produsele.", false);

        console.error(error);
    }
}


// Incarcarea brandurilor.
async function loadBrands() {

    const res = await fetch("/index.php/brands");
    const data = await res.json();

    if (!data.success) {
        throw new Error(data.message);
    }

    brandSelect.innerHTML = `
        <option value="">Fără brand</option>
    `;

    // Sortam brandurile alfabetic.
    data.brands.sort((a, b) =>
        a.name.localeCompare(b.name, "ro")
    );

    for (const brand of data.brands) {

        const option = document.createElement("option");

        option.value = brand.id;
        option.textContent = brand.name;

        brandSelect.appendChild(option);
    }
}


// Incarcarea categoriilor.
async function loadCategories() {

    const res = await fetch("/index.php/categories");
    const data = await res.json();

    if (!data.success) {
        throw new Error(data.message);
    }

    categories = data.categories;

    // Sortam categoriile alfabetic.
    categories.sort((a, b) =>
        a.name.localeCompare(b.name, "ro")
    );

    categoriesTree.innerHTML = "";

    // Construim arborele incepand cu parintii.
    renderCategories(null, categoriesTree);
}


// Construirea arborelui de categorii.
function renderCategories(parentId, container) {

    // Obtinem copiii categoriei curente.
    const children = categories.filter(category => {

        if (parentId === null) {
            return category.parent_id === null;
        }

        return Number(category.parent_id) === Number(parentId);
    });

    for (const category of children) {

        // Verificam daca aceasta categorie are copii.
        const hasChildren = categories.some(item =>
            Number(item.parent_id) === Number(category.id)
        );

        // Cream checkbox-ul.
        const checkbox = document.createElement("input");

        checkbox.type = "checkbox";
        checkbox.name = "category_ids[]";
        checkbox.value = category.id;

        checkbox.className = "category-checkbox cursor-pointer";

        checkbox.addEventListener("change", () => {

            if (checkbox.checked) {

                // Bifam automat parintii.
                checkParents(category.parent_id);

            } else {

                // Debifam automat descendentii.
                uncheckChildren(category.id);
            }

            showSelectedCategories();
        });

        // Cream denumirea categoriei.
        const name = document.createElement("span");

        name.textContent = category.name;

        // Daca exista subcategorii, cream o ramura.
        if (hasChildren) {

            const details = document.createElement("details");

            details.className = "py-1";

            const summary = document.createElement("summary");

            summary.className = "cursor-pointer py-1";

            checkbox.classList.add("mr-2");

            // Click pe checkbox fara deschiderea automata a ramurii.
            checkbox.addEventListener("click", event => {
                event.stopPropagation();
            });

            summary.appendChild(checkbox);
            summary.appendChild(name);

            details.appendChild(summary);

            // Container pentru subcategorii.
            const childContainer = document.createElement("div");

            childContainer.className =
                "ml-5 border-l border-gray-200 pl-4";

            // Apelam din nou functia pentru copii.
            renderCategories(category.id, childContainer);

            details.appendChild(childContainer);

            container.appendChild(details);

        } else {

            // Categoria finala, fara subcategorii.
            const label = document.createElement("label");

            label.className =
                "flex cursor-pointer items-center gap-2 py-1.5";

            label.appendChild(checkbox);
            label.appendChild(name);

            container.appendChild(label);
        }
    }
}


// Gaseste checkbox-ul unei categorii.
function findCategoryCheckbox(categoryId) {

    return categoriesTree.querySelector(
        `input[value="${Number(categoryId)}"]`
    );
}


// Bifeaza automat categoriile parinte.
function checkParents(parentId) {

    if (parentId === null) {
        return;
    }

    const checkbox = findCategoryCheckbox(parentId);

    if (checkbox) {
        checkbox.checked = true;
    }

    // Gasim categoria parinte.
    const parent = categories.find(category =>
        Number(category.id) === Number(parentId)
    );

    // Verificam daca parintele are la randul sau un parinte.
    if (parent) {
        checkParents(parent.parent_id);
    }
}


// Debifeaza automat toate subcategoriile.
function uncheckChildren(parentId) {

    const children = categories.filter(category =>
        Number(category.parent_id) === Number(parentId)
    );

    for (const child of children) {

        const checkbox = findCategoryCheckbox(child.id);

        if (checkbox) {
            checkbox.checked = false;
        }

        // Debifam si urmatorul nivel.
        uncheckChildren(child.id);
    }
}


// Afiseaza denumirile categoriilor selectate.
function showSelectedCategories() {

    const checkedBoxes = categoriesTree.querySelectorAll(
        ".category-checkbox:checked"
    );

    const names = [];

    for (const checkbox of checkedBoxes) {

        const category = categories.find(item =>
            Number(item.id) === Number(checkbox.value)
        );

        if (category) {
            names.push(category.name);
        }
    }

    selectedCategories.textContent = names.length > 0
        ? "Selectate: " + names.join(", ")
        : "Nicio categorie selectată.";
}


// Resetarea formularului.
function resetForm() {

    productForm.reset();

    productForm.elements["product_id"].value = "";

    productForm.elements["remove_image"].value = "0";

    formTitle.textContent = "Adăugare produs";

    saveProductBtn.textContent = "Salvează produsul";

    currentImage.removeAttribute("src");

    currentImageContainer.classList.add("hidden");

    // Inchidem toate ramurile.
    const branches = categoriesTree.querySelectorAll("details");

    for (const branch of branches) {
        branch.open = false;
    }

    showSelectedCategories();
}


// Deschiderea formularului.
addProductBtn.addEventListener("click", () => {

    if (!formReady) {
        showMessage("Brandurile și categoriile nu sunt încă disponibile.", false);
        return;
    }

    resetForm();

    productsMessage.classList.add("hidden");

    productForm.classList.remove("hidden");

    productForm.scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
});


// Inchiderea formularului.
cancelProductBtn.addEventListener("click", () => {

    resetForm();

    productForm.classList.add("hidden");
});


// Eliminarea imaginii existente.
removeImageBtn.addEventListener("click", () => {

    productForm.elements["remove_image"].value = "1";

    currentImageContainer.classList.add("hidden");
});


// Crearea sau actualizarea produsului.
productForm.addEventListener("submit", async event => {

    event.preventDefault();

    const productId =
        productForm.elements["product_id"].value;

    // Verificam pretul redus.
    const price = Number(productForm.elements["price"].value);

    const salePrice = productForm.elements["sale_price"].value;

    if (salePrice !== "" && Number(salePrice) >= price) {

        showMessage(
            "Prețul redus trebuie să fie mai mic decât prețul inițial.",
            false
        );

        return;
    }

    // Verificam dimensiunea imaginii.
    const imageFile = productForm.elements["image"].files[0];

    if (imageFile && imageFile.size > 2 * 1024 * 1024) {

        showMessage("Imaginea nu trebuie să depășească 2 MB.", false);

        return;
    }

    // FormData colecteaza campurile si imaginea.
    const formData = new FormData(productForm);

    // Stabilim URL-ul in functie de operatie.
    const url = productId
        ? `/index.php/products/${productId}`
        : "/index.php/products";

    saveProductBtn.disabled = true;

    try {

        const res = await fetch(url, {

            method: "POST",

            body: formData
        });

        const data = await res.json();

        if (!data.success) {

            showMessage(data.message, false);

            return;
        }

        showMessage(
            productId
                ? "Produsul a fost actualizat."
                : "Produsul a fost adăugat."
        );

        resetForm();

        productForm.classList.add("hidden");

        await loadProducts();

    } catch (error) {

        showMessage("Produsul nu a putut fi salvat.", false);

        console.error(error);

    } finally {

        saveProductBtn.disabled = false;
    }
});


// Editarea unui produs.
async function editProduct(id) {

    if (!formReady) {

        showMessage("Brandurile și categoriile nu sunt disponibile.", false);

        return;
    }

    try {

        const res = await fetch(`/index.php/products/${id}`);

        const data = await res.json();

        if (!data.success) {

            showMessage(data.message, false);

            return;
        }

        const product = data.product;

        resetForm();

        formTitle.textContent = "Editare produs";

        saveProductBtn.textContent = "Salvează modificările";

        // Completam formularul cu datele produsului.
        productForm.elements["product_id"].value = product.id;

        productForm.elements["name"].value = product.name;

        productForm.elements["slug"].value = product.slug;

        productForm.elements["brand_id"].value =
            product.brand_id ?? "";

        productForm.elements["description"].value =
            product.description ?? "";

        productForm.elements["price"].value = product.price;

        productForm.elements["sale_price"].value =
            product.sale_price ?? "";

        productForm.elements["stock"].value = product.stock;

        productForm.elements["sku"].value = product.sku ?? "";

        productForm.elements["barcode"].value =
            product.barcode ?? "";

        productForm.elements["is_recommended"].checked =
            Number(product.is_recommended) === 1;

        // Bifam categoriile produsului.
        for (const category of product.categories) {

            const checkbox = findCategoryCheckbox(category.id);

            if (checkbox) {

                checkbox.checked = true;

                checkParents(category.parent_id);

                // Deschidem toate ramurile parinte.
                let branch = checkbox.closest("details");

                while (branch) {

                    branch.open = true;

                    branch = branch.parentElement.closest("details");
                }
            }
        }

        showSelectedCategories();

        // Afisam imaginea existenta.
        if (product.image_path) {

            currentImage.src = product.image_path;

            currentImageContainer.classList.remove("hidden");
        }

        productsMessage.classList.add("hidden");

        productForm.classList.remove("hidden");

        productForm.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

    } catch (error) {

        showMessage("Produsul nu a putut fi încărcat.", false);

        console.error(error);
    }
}


// Stergerea unui produs.
async function deleteProduct(id, name) {

    const confirmed = confirm(
        `Sigur dorești să ștergi produsul "${name}"?`
    );

    if (!confirmed) {
        return;
    }

    try {

        const res = await fetch(`/index.php/products/${id}`, {

            method: "DELETE"
        });

        const data = await res.json();

        if (!data.success) {

            showMessage(data.message, false);

            return;
        }

        showMessage("Produsul a fost șters.");

        // Inchidem formularul daca editam produsul sters.
        if (
            Number(productForm.elements["product_id"].value) === Number(id)
        ) {

            resetForm();

            productForm.classList.add("hidden");
        }

        await loadProducts();

    } catch (error) {

        showMessage("Produsul nu a putut fi șters.", false);

        console.error(error);
    }
}


// Incarcarea initiala a paginii.
async function init() {

    await loadProducts();

    try {

        await loadBrands();

        await loadCategories();

        formReady = true;

    } catch (error) {

        showMessage(
            "Nu s-au putut încărca brandurile sau categoriile.",
            false
        );

        console.error(error);
    }
}

init();