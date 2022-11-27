const modal = document.querySelector(".modal");
const modalOverlay = document.querySelector(".modal-overlay");
const btnOpen = document.querySelector(".btn-open");
const btnClose = document.querySelector(".close-button");

btnOpen.addEventListener("click", () => {
  modal.style.display = "block";

  document.body.style.overflow = "hidden";
});

btnClose.addEventListener("click", () => {
  modal.style.display = "none";
});

window.addEventListener("click", (event) => {
  if (event.target !== modalOverlay) return;

  modal.style.display = "none";
});
