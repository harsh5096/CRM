// const exploreButton = document.querySelector(".Explore-button");

// exploreButton.addEventListener("mouseover", ()=>{
//     exploreButton.style.border = "3px solid black";
// });

// exploreButton.addEventListener("mouseout", ()=>{
//     exploreButton.style.backgroundColor = "";
//     exploreButton.style.border = "none";
// })

// exploreButton.addEventListener("click", ()=>{
//     window.location.href = "Explore.html";
// })

// // JS for Explore
// const homeButton = document.querySelector(".home-button");

// homeButton.addEventListener("click",()=>{

//     console.log("Clicked");
// })

// document.addEventListener("DOMContentLoaded", function() {
//     const hamburger = document.querySelector(".hamburger");
//     const navLinks = document.querySelector(".nav-links");
//     const authButtons = document.querySelector(".auth-buttons");

//     hamburger.addEventListener("click", function() {
//         navLinks.classList.toggle("show-menu");
//         authButtons.classList.toggle("show-menu");
//     });
// });




















function toggleMenu() {
    const navLinks = document.querySelector(".nav-links");
    const authButtons = document.querySelector(".auth-buttons");

    navLinks.classList.toggle("show-menu");
    authButtons.classList.toggle("show-menu");
}





document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();

        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
            const navbarHeight = 80; // Your navbar height
            const extraPadding = 1; // Extra space to avoid cutting content
            const yOffset = navbarHeight + extraPadding; // Total offset: 100px

            const y = targetElement.getBoundingClientRect().top + window.scrollY - yOffset;

            window.scrollTo({ top: y, behavior: "smooth" });
        }
    });
});
