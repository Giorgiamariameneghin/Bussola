const SIDEBAR_EL = document.getElementById("sidebar");
const btnToggle = document.getElementById("btn-toggle");
const btnCollapse = document.getElementById("btn-collapse");
const overlay = document.getElementById("overlay");

btnCollapse.addEventListener("click", () => {
  SIDEBAR_EL.classList.toggle("collapsed");
});

btnToggle.addEventListener("click", (e) => {
  e.preventDefault();
  SIDEBAR_EL.classList.toggle("toggled");
  overlay.classList.toggle("active");
});

overlay.addEventListener("click", () => {
  SIDEBAR_EL.classList.remove("toggled");
  overlay.classList.remove("active");
});
