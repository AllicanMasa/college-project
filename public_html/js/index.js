const menuBtn = document.getElementById("menu-btn");
const navLinks = document.getElementById("nav-links");
const menuBtnIcon = menuBtn.querySelector("i");

menuBtn.addEventListener("click", (e) => {
  navLinks.classList.toggle("open");

  const isOpen = navLinks.classList.contains("open");
  menuBtnIcon.setAttribute("class", isOpen ? "ri-close-line" : "ri-menu-line");
});

navLinks.addEventListener("click", (e) => {
  navLinks.classList.remove("open");
  menuBtnIcon.setAttribute("class", "ri-menu-line");
});

const scrollRevealOption = {
  distance: "50px",
  origin: "bottom",
  duration: 1000,
};

ScrollReveal().reveal(".gardenresort", {
  ...scrollRevealOption,
  delay: 4000,
});

ScrollReveal().reveal(".mainevent", {
  ...scrollRevealOption,
  delay: 4100,
});

ScrollReveal().reveal(".container_left h1", {
  ...scrollRevealOption,
});

ScrollReveal().reveal(".container_left .container_btn", {
  ...scrollRevealOption,
  delay: 500,
});

ScrollReveal().reveal(".container_right h4", {
  ...scrollRevealOption,
  delay: 2000,
});

ScrollReveal().reveal(".container_right h2", {
  ...scrollRevealOption,
  delay: 2500,
});

ScrollReveal().reveal(".container_right h3", {
  ...scrollRevealOption,
  delay: 3000,
});

ScrollReveal().reveal(".container_right p", {
  ...scrollRevealOption,
  delay: 3300,
});

ScrollReveal().reveal(".location", {
  ...scrollRevealOption,
  origin: "left",
  delay: 3000,
});

ScrollReveal().reveal(".socials span", {
  ...scrollRevealOption,
  origin: "top",
  delay: 3000,
  interval: 500,
});
