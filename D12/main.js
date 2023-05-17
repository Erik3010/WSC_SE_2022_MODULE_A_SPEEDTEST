const previewImages = Array.from(document.querySelectorAll(".preview-img"));

previewImages.forEach((image) => {
  image.addEventListener("mouseover", () => {
    image.src = `previews/${image.dataset.filename}.gif`;
  });

  image.addEventListener("mouseleave", () => {
    image.src = `previews/${image.dataset.filename}.png`;
  });
});
