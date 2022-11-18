const btnRemove = document.querySelector(".btn-remove");
const imageGrid = document.querySelector(".grid");

btnRemove.addEventListener("click", () => {
  const firstImage = imageGrid.querySelectorAll(".image")[0];
  if (!firstImage) return;

  firstImage.remove();
});
