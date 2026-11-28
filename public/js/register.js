document.querySelector("#register-form").addEventListener("submit", async (e) => {
    e.preventDefault();

    const name = e.target.name.value.trim();
    const email = e.target.email.value.trim();
    const password = e.target.password.value;
    const message = document.querySelector("#auth-message");

    message.classList.add("hidden");

    try {
        const res = await fetch("/index.php/users/register", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            credentials: "same-origin",
            body: JSON.stringify({ name, email, password })
        });

        const data = await res.json();

        if (data.success) {
            window.location.href = "/pages/login.php";
        } else {
            message.textContent = data.message;
            message.classList.remove("hidden");
        }

    } catch (error) {
        console.error(error);
        message.textContent = "Înregistrarea nu a putut fi realizată. Încercați din nou.";
        message.classList.remove("hidden");
    }
});