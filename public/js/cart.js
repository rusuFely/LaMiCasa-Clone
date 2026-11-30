// Trimitem o cerere catre API-ul cosului.
async function changeCart(url, method, body = null) {

    try {

        const response = await fetch(url, {
            method: method,
            headers: {
                "Content-Type": "application/json"
            },
            body: body
        });

        const data = await response.json();

        if (!data.success) {
            alert(data.message);
            return;
        }

        // Reincarcam pagina cu datele actualizate.
        location.reload();

    } catch (error) {

        alert("A aparut o eroare.");

    }

}


// Selectam toate produsele din cos.
const cartItems = document.querySelectorAll("[data-cart-item]");

cartItems.forEach(item => {

    const productId = item.dataset.productId;

    const minusBtn = item.querySelector("[data-cart-minus]");
    const plusBtn = item.querySelector("[data-cart-plus]");
    const quantity = item.querySelector("[data-cart-quantity]");
    const removeBtn = item.querySelector("[data-cart-remove]");

    // Micsoram cantitatea.
    minusBtn.addEventListener("click", () => {

        const currentQuantity = Number(quantity.value);

        if (currentQuantity > 1) {

            changeCart(
                "/index.php/cart/" + productId,
                "PUT",
                JSON.stringify({
                    quantity: currentQuantity - 1
                })
            );

        }

    });

    // Marim cantitatea.
    plusBtn.addEventListener("click", () => {

        const currentQuantity = Number(quantity.value);
        const max = Number(quantity.max);

        if (currentQuantity < max) {

            changeCart(
                "/index.php/cart/" + productId,
                "PUT",
                JSON.stringify({
                    quantity: currentQuantity + 1
                })
            );

        }

    });

    // Eliminam produsul.
    removeBtn.addEventListener("click", () => {

        if (confirm("Elimini produsul din cos?")) {

            changeCart(
                "/index.php/cart/" + productId,
                "DELETE"
            );

        }

    });

});


// Golim intregul cos.
const clearCartBtn = document.querySelector("#clear-cart");

if (clearCartBtn) {

    clearCartBtn.addEventListener("click", () => {

        if (confirm("Doresti sa golesti cosul?")) {

            changeCart(
                "/index.php/cart",
                "DELETE"
            );

        }

    });

}