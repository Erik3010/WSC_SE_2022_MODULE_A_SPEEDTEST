const fileUpload = document.querySelector("#upload");
const imagePreviewEl = document.querySelector(".image-preview");
const magnifier = document.querySelector(".magnifier");

fileUpload.addEventListener("change", (event) => {
  const [file] = event.target.files;

  const prevImage = imagePreviewEl.querySelector("img");
  prevImage && prevImage.remove();

  const image = document.createElement("img");
  image.src = URL.createObjectURL(file);

  imagePreviewEl.appendChild(image);
});

// imagePreviewEl.addEventListener("mouseover", () => {
//   magnifier.style.display = "block";
// });

// imagePreviewEl.addEventListener("mouseleave", () => {
//   magnifier.style.display = "none";
// });

const zoom = 2;
imagePreviewEl.addEventListener("mousemove", (event) => {
  const image = imagePreviewEl.querySelector("img");

  magnifier.style.backgroundImage = `url(${image.src})`;
  magnifier.style.backgroundSize = `${image.width * zoom}px ${
    image.height * zoom
  }px`;

  const { offsetX, offsetY } = event;

  magnifier.style.top = `${offsetY}px`;
  magnifier.style.left = `${offsetX}px`;

  const magnifierRect = magnifier.getBoundingClientRect();

  const x = (offsetX * zoom - magnifierRect.width / 2) * -1;
  const y = (offsetY * zoom - magnifierRect.height / 2) * -1;
  magnifier.style.backgroundPosition = `${x}px ${y}px`;
});
