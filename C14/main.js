const fileUpload = document.querySelector("#upload");
const imagePreviewEl = document.querySelector(".image-preview");
const magnifier = document.querySelector(".magnifier");
const result = document.querySelector("#result");

const zoom = 5;

const generateMagnifierGrid = () => {
  for (let i = 0; i < 13 * 13; i++) {
    const div = document.createElement("div");
    magnifier.appendChild(div);
  }
};

fileUpload.addEventListener("change", (event) => {
  const [file] = event.target.files;

  const prevImage = imagePreviewEl.querySelector("img");
  prevImage && prevImage.remove();

  const image = document.createElement("img");
  image.src = URL.createObjectURL(file);

  imagePreviewEl.appendChild(image);
});

imagePreviewEl.addEventListener("mouseover", () => {
  magnifier.style.visibility = "visible";
});

imagePreviewEl.addEventListener("mouseleave", () => {
  magnifier.style.visibility = "hidden";
});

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

imagePreviewEl.addEventListener("click", (event) => {
  const { offsetX, offsetY } = event;

  const image = imagePreviewEl.querySelector("img");

  const canvas = document.createElement("canvas");
  canvas.width = image.width;
  canvas.height = image.height;

  const ctx = canvas.getContext("2d");

  ctx.drawImage(image, 0, 0, image.width, image.height);
  // document.body.append(canvas);

  const { data } = ctx.getImageData(offsetX, offsetY, 1, 1);
  const [r, g, b] = data;

  const colorString = `rgb(${r}, ${g}, ${b})`;
  result.innerHTML = colorString;
  result.style.background = colorString;
});

generateMagnifierGrid();
