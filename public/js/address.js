const addressDetails = document.querySelector("#address-details");
const addressInfo = document.querySelector("#address-info");
const addressForm = document.querySelector("#address-form");

const editAddressBtn = document.querySelector("#edit-address-btn");
const editAddressText = document.querySelector("#edit-address-text");
const cancelAddressBtn = document.querySelector("#cancel-address-btn");

const addressMessage = document.querySelector("#address-message");
const postalCodeMessage = document.querySelector("#postal-code-message");

// Adresa salvată în baza de date
let savedAddress = null;

// Încărcarea adresei
async function loadAddress() {

    const res = await fetch("/index.php/addresses/me");
    const data = await res.json();

    if (res.status === 401) {
        window.location.href = "/pages/login.php";
        return;
    }

    if (!data.success) {
        addressInfo.textContent = data.message;
        return;
    }

    savedAddress = data.address;

    if (savedAddress) {

        addressInfo.textContent = [
            savedAddress.name,
            savedAddress.street,
            savedAddress.city,
            savedAddress.region,
            savedAddress.postal_code,
            "Republica Moldova"
        ].join("\n");

        editAddressText.textContent = "EDITEAZĂ ADRESA";

    } else {

        addressInfo.textContent = "Nu ați adăugat încă o adresă.";

        editAddressText.textContent = "ADAUGĂ ADRESA";
    }

    editAddressBtn.disabled = false;
}

// Deschiderea formularului
editAddressBtn.addEventListener("click", () => {

    addressDetails.classList.add("hidden");
    addressForm.classList.remove("hidden");

    addressMessage.classList.add("hidden");
    postalCodeMessage.classList.add("hidden");

    addressForm.reset();

    // Completăm formularul cu adresa existentă
    if (savedAddress) {
        addressForm.region.value = savedAddress.region;
        addressForm.city.value = savedAddress.city;
        addressForm.street.value = savedAddress.street;
        addressForm.postal_code.value = savedAddress.postal_code;
    }
});

// Anularea modificărilor
cancelAddressBtn.addEventListener("click", () => {

    addressForm.classList.add("hidden");
    addressDetails.classList.remove("hidden");

    addressMessage.classList.add("hidden");
    postalCodeMessage.classList.add("hidden");
});

// Verificarea modificării adresei
function resetPostalCode() {

    if (!savedAddress) {
        return;
    }

    addressForm.postal_code.value = "";

    postalCodeMessage.classList.remove("hidden");
}

// Dacă adresa se schimbă, codul poștal trebuie introdus din nou
addressForm.region.addEventListener("input", resetPostalCode);
addressForm.city.addEventListener("input", resetPostalCode);
addressForm.street.addEventListener("input", resetPostalCode);

// Salvarea adresei
addressForm.addEventListener("submit", async (e) => {

    e.preventDefault();
    const region = addressForm.region.value.trim();
    const city = addressForm.city.value.trim();
    const street = addressForm.street.value.trim();
    const postal_code = addressForm.postal_code.value.trim();

    const res = await fetch("/index.php/addresses/me", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            region,
            city,
            street,
            postal_code
        })
    });

    const data = await res.json();

    if (res.status === 401) {
        window.location.href = "/pages/login.php";
        return;
    }

    addressMessage.textContent = data.message;

    addressMessage.classList.remove(
        "hidden",
        "text-red-600",
        "text-green-600"
    );

    if (data.success) {

        addressMessage.classList.add("text-green-600");

        addressForm.classList.add("hidden");
        addressDetails.classList.remove("hidden");

        postalCodeMessage.classList.add("hidden");

        await loadAddress();

    } else {

        addressMessage.classList.add("text-red-600");
    }
});

// Încărcăm adresa la deschiderea paginii
loadAddress();