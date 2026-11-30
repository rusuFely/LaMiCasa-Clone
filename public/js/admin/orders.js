const statusSelects = document.querySelectorAll("[data-order-status]");

statusSelects.forEach(select => {

    select.addEventListener("change", async () => {

        const orderId = select.dataset.orderId;
        const currentStatus = select.dataset.currentStatus;
        const newStatus = select.value;

        if (!confirm("Modifici statutul comenzii?")) {
            select.value = currentStatus;
            return;
        }

        select.disabled = true;

        try {

            const response = await fetch("/index.php/orders/" + orderId, {
                method: "PUT",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    status: newStatus
                })
            });

            const data = await response.json();

            if (!data.success) {
                alert(data.message);
                select.value = currentStatus;
                return;
            }

            location.reload();

        } catch (error) {

            alert("A aparut o eroare.");
            select.value = currentStatus;

        } finally {

            select.disabled = false;

        }

    });

});