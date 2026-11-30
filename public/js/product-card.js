// Selectam toate cardurile produselor.
const productCards = document.querySelectorAll("[data-product-card]");

productCards.forEach(card => {

    const minusBtn = card.querySelector("[data-quantity-minus]");
    const plusBtn = card.querySelector("[data-quantity-plus]");
    const quantity = card.querySelector("[data-quantity]");
    const addToCartBtn = card.querySelector("[data-add-to-cart]");

    // Produsele fara stoc nu au selector de cantitate.
    if (!quantity) {
        return;
    }

    // Cantitatea minima si maxima.
    const min = Number(quantity.min);
    const max = Number(quantity.max);

    // Micsoram cantitatea.
    minusBtn.addEventListener("click", () => {

        const currentQuantity = Number(quantity.value);

        if (currentQuantity > min) {
            quantity.value = currentQuantity - 1;
        }

    });

    // Marim cantitatea.
    plusBtn.addEventListener("click", () => {

        const currentQuantity = Number(quantity.value);

        if (currentQuantity < max) {
            quantity.value = currentQuantity + 1;
        }

    });

    // Adaugam produsul in cos.
    if (addToCartBtn) {

        addToCartBtn.addEventListener("click", async () => {

            const productId = Number(addToCartBtn.dataset.productId);
            const selectedQuantity = Number(quantity.value);

            addToCartBtn.disabled = true;

            try {

                const response = await fetch("/index.php/cart", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: selectedQuantity
                    })
                });

                const data = await response.json();

                if (!data.success) {
                    alert(data.message);
                    return;
                }

                // Actualizam numarul produselor din header.
                const cartCount = document.querySelector("#cart-count");

                if (cartCount) {
                    cartCount.textContent = data.cart.count;
                }

                // Actualizam contorul din header-ul mobil.
                const mobileCartCount = document.querySelector("#mobile-cart-count");

                if (mobileCartCount) {
                    mobileCartCount.textContent = data.cart.count;
                }

                const bottomCartCount = document.querySelector("#bottom-cart-count");

                if (bottomCartCount) {
                    bottomCartCount.textContent = data.cart.count;
                }

                // Actualizam suma produselor din header.
                const cartTotal = document.querySelector("#cart-total");

                if (cartTotal) {
                    cartTotal.textContent =
                        data.cart.subtotal.toFixed(2) + " MDL";
                }

                alert(data.message);

            } catch (error) {

                alert("Nu s-a putut adauga produsul in cos.");

            } finally {

                addToCartBtn.disabled = false;

            }

        });

    }

});