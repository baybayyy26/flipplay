
const menuToggle = document.getElementById("menu-toggle");
const navMenu = document.getElementById("nav-menu");

menuToggle.addEventListener("click", function () {
    const isOpen = menuToggle.getAttribute("aria-expanded") === "true";

    if (isOpen) {
        navMenu.style.opacity = "0";
        navMenu.style.visibility = "hidden";
        navMenu.style.transform = "translateY(-6px)";
        navMenu.style.pointerEvents = "none";
        menuToggle.setAttribute("aria-expanded", "false");
    } else {
        navMenu.style.visibility = "visible";
        navMenu.style.opacity = "1";
        navMenu.style.transform = "translateY(0)";
        navMenu.style.pointerEvents = "auto";
        menuToggle.setAttribute("aria-expanded", "true");
    }
});


const contactForm = document.getElementById("contact-form");
const nameInput = document.getElementById("name");
const emailInput = document.getElementById("email");
const messageInput = document.getElementById("message");
const formMessage = document.getElementById("form-message");

contactForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const name = nameInput.value.trim();
    const email = emailInput.value.trim();
    const message = messageInput.value.trim();

    // Periksa apakah ada input yang kosong
    if (name === "" || email === "" || message === "") {
        formMessage.textContent = "Semua kolom wajib diisi!";
        formMessage.style.color = "#f87171";
        return;
    }

    // Periksa format email
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(email)) {
        formMessage.textContent = "Format email tidak valid!";
        formMessage.style.color = "#f87171";
        return;
    }

    // Jika semua input valid
    formMessage.textContent = "Pesan berhasil divalidasi!";
    formMessage.style.color = "#4ade80";
});
