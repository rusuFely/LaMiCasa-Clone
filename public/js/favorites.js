// Actualizam contoarele din header si bottom-nav.
function updateFavoriteCount(count) {

    const favoritesCount = document.querySelector("#favorites-count");
    const mobileFavoritesCount = document.querySelector("#mobile-favorites-count");

    if (favoritesCount) {
        favoritesCount.textContent = count;
    }

    if (mobileFavoritesCount) {
        mobileFavoritesCount.textContent = count;
    }
}

// Adaugare si eliminare din favorite.
const favoriteButtons = document.querySelectorAll("[data-add-to-favorites]");

favoriteButtons.forEach(button => {

    button.addEventListener("click", async () => {

        const productId = button.dataset.productId;
        const isFavorite = button.dataset.favorite === "1";

        let url = "/index.php/favorites";
        let method = "POST";

        if (isFavorite) {
            url = "/index.php/favorites/" + productId;
            method = "DELETE";
        }

        button.disabled = true;

        try {

            const response = await fetch(url, {
                method: method,
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    product_id: Number(productId)
                })
            });

            // Vizitatorul trebuie sa se autentifice.
            if (response.status === 401) {
                window.location.href = "/pages/login.php";
                return;
            }

            const data = await response.json();

            if (!data.success) {
                alert(data.message);
                return;
            }

            updateFavoriteCount(data.count);

            const icon = button.querySelector("i");
            const text = button.querySelector("span");

            if (isFavorite) {

                button.dataset.favorite = "0";

                icon.classList.remove("fa-solid", "text-red-600");
                icon.classList.add("fa-regular");

                text.textContent = "Adaugă la lista de dorințe";

            } else {

                button.dataset.favorite = "1";

                icon.classList.remove("fa-regular");
                icon.classList.add("fa-solid", "text-red-600");

                text.textContent = "Elimină din lista de dorințe";
            }

        } catch (error) {

            alert("A aparut o eroare.");

        } finally {

            button.disabled = false;
        }
    });
});

// Eliminare din pagina de favorite.
const removeFavoriteButtons = document.querySelectorAll("[data-remove-favorite]");

removeFavoriteButtons.forEach(button => {

    button.addEventListener("click", async () => {

        const productId = button.dataset.productId;

        button.disabled = true;

        try {

            const response = await fetch(
                "/index.php/favorites/" + productId,
                {
                    method: "DELETE"
                }
            );

            if (response.status === 401) {
                window.location.href = "/pages/login.php";
                return;
            }

            const data = await response.json();

            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message);
            }

        } catch (error) {

            alert("A aparut o eroare.");

        } finally {

            button.disabled = false;
        }
    });
});