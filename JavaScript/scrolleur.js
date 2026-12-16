const postIdee = document.querySelector("#listeIdee");

let currentpostIdee = null;

const observer = new IntersectionObserver(entries => {

    entries.forEach(entry => {

        if (entry.isIntersecting) {

            if (currentpostIdee !== entry.target) {

                currentpostIdee = entry.target;

                console.log(
                    "Idée visible :",
                    currentpostIdee.textContent
                );

            }

        }

    });

}, {
    root: postIdee,
    threshold: 0.7
});

document.querySelectorAll("#listeIdee .card").forEach(postIdee => {
    observer.observe(postIdee);
});





// le form qui se réduit
document.addEventListener("DOMContentLoaded", () => {
    const formulaire = document.querySelector(".formulaireDiv");
    if (!formulaire) return;

    const MARGE = 80; // distance en px autour du formulaire

    document.addEventListener("mousemove", (e) => {
        const r = formulaire.getBoundingClientRect();
        const proche =
            e.clientY < r.bottom + MARGE &&
            e.clientY > r.top - MARGE;

        formulaire.classList.toggle("ouvert", proche);
    });
});

// pour le css en mod mobile
document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector("header"); // adapte le sélecteur si besoin
    if (!header) return;

    const majHauteur = () => {
        const bas = header.getBoundingClientRect().bottom;
        // max(0, ...) : si le header est sorti de l'écran au scroll, on retombe à 0
        document.documentElement.style.setProperty(
            "--bas-header",
            Math.max(0, bas) + "px"
        );
    };

    majHauteur();
    new ResizeObserver(majHauteur).observe(header); // header qui change de taille
    window.addEventListener("scroll", majHauteur, { passive: true });
    window.addEventListener("resize", majHauteur);
});

