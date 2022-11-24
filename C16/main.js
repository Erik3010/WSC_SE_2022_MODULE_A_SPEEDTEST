const colors = [...document.querySelectorAll(".color")];
const canvasTransformer = document.querySelector(".canvas-transformer");
const canvasContainer = document.querySelector(".canvas-container");
const btnJpg = document.querySelector(".btn-jpg");
const btnPng = document.querySelector(".btn-png");

const canvas = document.querySelector("#canvas");
const ctx = canvas.getContext("2d");

const prevPos = { x: 0, y: 0 };
const curPos = { x: 0, y: 0 };

let isMouseDown = false;
let strokeColor = "#000000";

const handleMouseDown = ({ offsetX, offsetY }) => {
  isMouseDown = true;

  prevPos.x = offsetX;
  prevPos.y = offsetY;
};
const handleMouseMove = ({ offsetX, offsetY }) => {
  if (!isMouseDown) return;

  ctx.beginPath();

  ctx.moveTo(prevPos.x, prevPos.y);
  ctx.lineTo(offsetX, offsetY);

  ctx.lineWidth = "5";
  ctx.strokeStyle = strokeColor;
  ctx.lineCap = "round";

  ctx.stroke();
  ctx.closePath();

  prevPos.x = offsetX;
  prevPos.y = offsetY;
};
const handleMouseUp = () => {
  isMouseDown = false;
  prevPos.x = 0;
  prevPos.y = 0;
};

canvas.addEventListener("mousedown", handleMouseDown);
canvas.addEventListener("mousemove", handleMouseMove);
canvas.addEventListener("mouseup", handleMouseUp);

colors.forEach((color) => {
  color.addEventListener("click", () => {
    const newColor = color.getAttribute("data-color");

    document
      .querySelector(`[data-color="${strokeColor}"]`)
      .classList.remove("selected");

    strokeColor = newColor;
    color.classList.add("selected");
  });
});

let isTransformerMouseDown = false;
const currentCanvasSize = { width: canvas.width, height: canvas.height };
const transformerPos = { x: 0, y: 0 };
canvasTransformer.addEventListener("mousedown", (event) => {
  const { clientX, clientY } = event;
  isTransformerMouseDown = true;

  transformerPos.x = clientX;
  transformerPos.y = clientY;
});
window.addEventListener("mousemove", (event) => {
  if (!isTransformerMouseDown) return;

  const { clientX, clientY } = event;

  const delta = {
    x: clientX - transformerPos.x,
    y: clientY - transformerPos.y,
  };

  const width = currentCanvasSize.width + delta.x;
  const height = currentCanvasSize.height + delta.y;

  canvasContainer.style.width = `${width}px`;
  canvasContainer.style.height = `${height}px`;

  canvas.width = width;
  canvas.height = height;

  console.log(delta);
});

window.addEventListener("mouseup", () => {
  isTransformerMouseDown = false;
  transformerPos.x = 0;
  transformerPos.y = 0;

  currentCanvasSize.width = canvas.width;
  currentCanvasSize.height = canvas.height;
});

const downloadImage = (type) => {
  const mimeType = {
    jpg: "image/jpeg",
    png: "image/png",
  };

  const link = document.createElement("a");
  link.download = `canvas.${type}`;
  link.href = canvas.toDataURL(mimeType);

  document.body.appendChild(link);
  link.click();

  link.remove();
};

btnJpg.addEventListener("click", () => downloadImage("jpg"));
btnPng.addEventListener("click", () => downloadImage("png"));
