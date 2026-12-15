const feed = document.querySelector("#listeIdee");

let currentCard = null;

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
    root: feed,
    threshold: 0.7
});

document.querySelectorAll("#listeIdee .card").forEach(postIdee => {
    observer.observe(postIdee);
});