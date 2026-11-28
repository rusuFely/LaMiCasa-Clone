const accountForm = document.querySelector("#account-form");
const accountMessage = document.querySelector("#account-message");
const logoutBtn = document.querySelector("#logout-btn");

// Afișarea datelor utilizatorului
async function loadAccount() {

    const res = await fetch("/index.php/users/me");
    const data = await res.json();

    if (data.success) {
        accountForm.name.value = data.user.name;
        accountForm.email.value = data.user.email;
        accountForm.phone.value = data.user.phone || "";
    } else {
        window.location.href = "/pages/login.php";
    }
}

// Actualizarea profilului
if (accountForm) {

    loadAccount();

    accountForm.addEventListener("submit", async (e) => {

        e.preventDefault();

        accountMessage.classList.add("hidden");

        const name = accountForm.name.value.trim();
        const email = accountForm.email.value.trim();
        const phone = accountForm.phone.value.trim();

        const current_password = accountForm.current_password.value;
        const new_password = accountForm.new_password.value;
        const confirm_password = accountForm.confirm_password.value;

        const res = await fetch("/index.php/users/me", {
            method: "PUT",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                name,
                email,
                phone,
                current_password,
                new_password,
                confirm_password
            })
        });

        const data = await res.json();

        // Afișarea mesajului
        accountMessage.textContent = data.message;
        accountMessage.classList.remove(
            "hidden",
            "text-red-600",
            "text-green-600"
        );

        if (data.success) {

            accountMessage.classList.add("text-green-600");

            // Golim câmpurile pentru parolă
            accountForm.current_password.value = "";
            accountForm.new_password.value = "";
            accountForm.confirm_password.value = "";

        } else {

            accountMessage.classList.add("text-red-600");
        }
    });
}

// Deconectare
if (logoutBtn) {

    logoutBtn.addEventListener("click", async () => {

        const res = await fetch("/index.php/users/logout", {
            method: "POST"
        });

        const data = await res.json();

        if (data.success) {
            window.location.href = "/pages/login.php";
        } else {
            alert(data.message);
        }
    });
}