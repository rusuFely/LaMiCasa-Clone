// Selectam toate cardurile produselor.
const productCards = document.querySelectorAll("[data-product-card]");

productCards.forEach(card => {

    const minusBtn = card.querySelector("[data-quantity-minus]");
    const plusBtn = card.querySelector("[data-quantity-plus]");
    const quantity = card.querySelector("[data-quantity]");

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

});