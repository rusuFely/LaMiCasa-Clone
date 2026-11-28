const productsList = document.querySelector("#products-list");
const productsMessage = document.querySelector("#products-message");

// Obținerea produselor din baza de date
async function loadProducts() {

    const res = await fetch("/index.php/products");
    const data = await res.json();

    if (!data.success) {
        productsMessage.textContent = data.message;
        productsMessage.classList.remove("hidden");
        return;
    }

    productsList.innerHTML = "";

    // Afișarea fiecărui produs în tabel
    for (const product of data.products) {

        const row = document.createElement("tr");

        row.className = "border-b border-gray-200";

        row.innerHTML = `
            <td class="p-3">${product.id}</td>
            <td class="p-3 product-name"></td>
            <td class="p-3">${Number(product.price).toFixed(2)} lei</td>
            <td class="p-3">${product.stock}</td>

            <td class="p-3">
                <div class="flex gap-3">

                    <button type="button"
                        data-id="${product.id}"
                        class="edit-btn cursor-pointer text-blue-600">
                        <i class="fa-solid fa-pen"></i>
                    </button>

                    <button type="button"
                        data-id="${product.id}"
                        class="delete-btn cursor-pointer text-red-600">
                        <i class="fa-solid fa-trash"></i>
                    </button>

                </div>
            </td>
        `;

        row.querySelector(".product-name").textContent = product.name;

        productsList.appendChild(row);
    }
}

loadProducts();