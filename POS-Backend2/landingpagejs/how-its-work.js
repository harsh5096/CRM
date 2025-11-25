document.addEventListener("DOMContentLoaded", function () {
    const faqItems = document.querySelectorAll(".faq-item");

    faqItems.forEach(item => {
        const question = item.querySelector(".faq-question");

        question.addEventListener("click", function () {
            // Toggle active class
            item.classList.toggle("active");

            // Rotate dropdown icon
            const icon = item.querySelector(".icon");
            if (item.classList.contains("active")) {
                icon.innerHTML = "▲"; // Upward arrow when expanded
            } else {
                icon.innerHTML = "▼"; // Downward arrow when collapsed
            }
        });
    });
});


