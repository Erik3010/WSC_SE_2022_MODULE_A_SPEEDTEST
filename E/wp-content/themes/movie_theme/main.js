const modal = document.querySelector(".modal-overlay");
const btnClose = document.querySelector(".btn-close");
const btnModal = [...document.querySelectorAll(".btn-modal")];

btnClose.addEventListener("click", () => {
  modal.classList.remove("active");
});

for (const btn of btnModal) {
  btn.addEventListener("click", () => {
    const content = document.querySelector(
      `#content-${btn.dataset.id}`
    ).innerHTML;

    modal.querySelector(".modal-header h3").innerHTML = btn.dataset.title;
    modal.querySelector(".modal-content").innerHTML = content;

    modal.classList.add("active");
  });
}
