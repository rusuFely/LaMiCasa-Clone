document.querySelector("#login-form").addEventListener("submit", async (e) => {
    e.preventDefault();

    const email = e.target.email.value.trim();
    const password = e.target.password.value;
    const message = document.querySelector("#auth-message");

    message.classList.add("hidden");

    try {
        const res = await fetch("/index.php/users/login", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            credentials: "same-origin",
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (data.success) {
            if (data.user.user_type === "ADMIN") {
                window.location.href = "/pages/admin/index.php";
            } else {
                window.location.href = "/pages/account.php";
            }
        } else {
            message.textContent = data.message;
            message.classList.remove("hidden");
        }

    } catch (error) {
        console.error(error);
        message.textContent = "Autentificarea nu a putut fi realizată. Încercați din nou.";
        message.classList.remove("hidden");
    }
});