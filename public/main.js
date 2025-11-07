const menuBtn = document.getElementById("menu-btn");
const navLinks = document.getElementById("nav-links");
const menuBtnIcon = menuBtn ? menuBtn.querySelector("i") : null;

if (menuBtn && navLinks && menuBtnIcon) {
  menuBtn.addEventListener("click", () => {
    navLinks.classList.toggle("open");
    const isOpen = navLinks.classList.contains("open");
    menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line"); // fixed typo
  });

  // close on any link click (mobile)
  navLinks.addEventListener("click", (e) => {
    if (e.target.tagName === "A") {
      navLinks.classList.remove("open");
      menuBtnIcon.setAttribute("class", "ri-menu-line");
    }
  });
}

const scrollRevealOption = {
  origin: "bottom",
  distance: "50px",
  duration: 1000,
};

// Guard if ScrollReveal CDN not loaded
if (typeof ScrollReveal !== "undefined") {
  ScrollReveal().reveal(".header__image img", { ...scrollRevealOption, origin: "right" });
  ScrollReveal().reveal(".header__content p", { ...scrollRevealOption, delay: 300 });
  ScrollReveal().reveal(".header__content h1", { ...scrollRevealOption, delay: 600 });
  ScrollReveal().reveal(".header__btns", { ...scrollRevealOption, delay: 900 });

  ScrollReveal().reveal(".destination__card", { ...scrollRevealOption, interval: 200 });
  ScrollReveal().reveal(".showcase__image img", { ...scrollRevealOption, origin: "left" });
  ScrollReveal().reveal(".showcase__content h4", { ...scrollRevealOption, delay: 300 });
  ScrollReveal().reveal(".showcase__content p", { ...scrollRevealOption, delay: 600 });
  ScrollReveal().reveal(".showcase__btn", { ...scrollRevealOption, delay: 900 }); // added dot
  ScrollReveal().reveal(".banner__card", { ...scrollRevealOption, interval: 200 });
  ScrollReveal().reveal(".discover__card", { ...scrollRevealOption, interval: 200 });
}

// Optional Swiper init (if you add a .swiper container)
if (typeof Swiper !== "undefined") {
  new Swiper(".swiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    pagination: { el: ".swiper-pagination", clickable: true },
    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
  });
}
