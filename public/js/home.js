document.addEventListener("DOMContentLoaded", () => {

    // ==========================
    // BANNERE
    // ==========================

    const sliders = document.querySelectorAll("[data-banner-slider]");

    sliders.forEach(slider => {

        const slides = slider.querySelectorAll("[data-banner-slide]");
        const prevBtn = slider.querySelector("[data-banner-prev]");
        const nextBtn = slider.querySelector("[data-banner-next]");
        const dots = slider.querySelectorAll("[data-banner-dot]");

        let currentIndex = 0;

        // Afisarea bannerului selectat.
        function showSlide(index) {

            slides.forEach(slide => {
                slide.classList.add("hidden");
            });

            slides[index].classList.remove("hidden");

            // Actualizarea cerculetelor.
            dots.forEach(dot => {
                dot.classList.remove("bg-white");
                dot.classList.add("bg-white/40");
            });

            if (dots[index]) {
                dots[index].classList.remove("bg-white/40");
                dots[index].classList.add("bg-white");
            }
        }

        // Bannerul urmator.
        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }

        // Bannerul anterior.
        function prevSlide() {
            currentIndex =
                (currentIndex - 1 + slides.length) % slides.length;

            showSlide(currentIndex);
        }

        // Navigare prin sageti.
        prevBtn.addEventListener("click", prevSlide);
        nextBtn.addEventListener("click", nextSlide);

        // Navigare prin cerculete.
        dots.forEach((dot, index) => {

            dot.addEventListener("click", () => {
                currentIndex = index;
                showSlide(currentIndex);
            });

        });

        // Schimbare automata la fiecare 7 secunde.
        setInterval(nextSlide, 7000);

    });


    // ==========================
    // CARUSELE PRODUSE SI CATEGORII
    // ==========================

    const carousels = document.querySelectorAll("[data-carousel]");

    carousels.forEach(carousel => {

        const track = carousel.querySelector("[data-carousel-track]");
        const prevBtn = carousel.querySelector("[data-carousel-prev]");
        const nextBtn = carousel.querySelector("[data-carousel-next]");

        // Daca sectiunea nu contine produse sau categorii.
        if (!track) {
            return;
        }

        // Calculam distanta de deplasare.
        function getScrollDistance() {

            const firstCard = track.firstElementChild;

            const gap = parseFloat(
                getComputedStyle(track).columnGap
            ) || 0;

            return firstCard.offsetWidth + gap;
        }

        // Deplasare spre stanga.
        prevBtn.addEventListener("click", () => {

            track.scrollBy({
                left: -getScrollDistance(),
                behavior: "smooth"
            });

        });

        // Deplasare spre dreapta.
        nextBtn.addEventListener("click", () => {

            track.scrollBy({
                left: getScrollDistance(),
                behavior: "smooth"
            });

        });

        // Verificam daca sagetile trebuie afisate.
        function updateButtons() {

            prevBtn.disabled = track.scrollLeft <= 1;

            nextBtn.disabled =
                track.scrollLeft + track.clientWidth >=
                track.scrollWidth - 1;
        }

        // Actualizam sagetile dupa scroll.
        track.addEventListener("scroll", updateButtons);


        // Actualizam sagetile la redimensionarea ferestrei.
        window.addEventListener("resize", updateButtons);

        // Verificare initiala.
        updateButtons();

    });

});