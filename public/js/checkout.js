const checkoutForm = document.querySelector("#checkout-form");
const submitBtn = document.querySelector("#submit-order");
const message = document.querySelector("#checkout-message");

checkoutForm.addEventListener("submit", async (e) => {

    e.preventDefault();

    const name = checkoutForm.customer_name.value.trim();
    const phone = checkoutForm.phone.value.trim();
    const address = checkoutForm.address.value.trim();

    submitBtn.disabled = true;
    message.classList.add("hidden");

    try {

        const response = await fetch("/index.php/orders", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                customer_name: name,
                phone: phone,
                address: address
            })
        });

        const data = await response.json();

        if (!data.success) {
            message.textContent = data.message;
            message.classList.remove("hidden");
            return;
        }

        // Ascundem formularul.
        document.querySelector("#checkout-content")
            .classList.add("hidden");

        // Afisam confirmarea comenzii.
        document.querySelector("#order-number")
            .textContent = data.order_id;

        document.querySelector("#order-success")
            .classList.remove("hidden");

        // Actualizam cosul din header.
        document.querySelector("#cart-count").textContent = "0";
        document.querySelector("#mobile-cart-count").textContent = "0";
        document.querySelector("#cart-total").textContent = "0.00 MDL";
        document.querySelector("#bottom-cart-count").textContent = "0";

    } catch (error) {

        message.textContent = "A aparut o eroare.";
        message.classList.remove("hidden");

    } finally {

        submitBtn.disabled = false;

    }

});