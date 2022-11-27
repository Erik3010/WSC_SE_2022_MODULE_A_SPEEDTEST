const colorsEl = [...document.querySelectorAll(".color")];

const canvas = document.querySelector("#canvas");
const ctx = canvas.getContext("2d");

const squareCount = 16;
const squareSize = canvas.width / squareCount;

const squares = [];
let pixelColor =
  colorsEl
    .find((colorEl) => colorEl.classList.contains("active"))
    ?.getAttribute("data-color") ?? "#000000";

const drawGrid = () => {
  for (let i = 0; i <= squareCount; i++) {
    ctx.beginPath();
    ctx.moveTo(i * squareSize, 0);
    ctx.lineTo(i * squareSize, canvas.height);
    ctx.strokeStyle = "#000";
    ctx.stroke();
    ctx.closePath();

    ctx.beginPath();
    ctx.moveTo(0, i * squareSize);
    ctx.lineTo(canvas.width, i * squareSize);
    ctx.strokeStyle = "#000";
    ctx.stroke();
    ctx.closePath();
  }
};

const render = () => {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  squares.forEach((square) => {
    const { x, y, color } = square;

    ctx.beginPath();
    ctx.rect(x * squareSize, y * squareSize, squareSize, squareSize);
    ctx.fillStyle = color;
    ctx.fill();

    ctx.closePath();
  });

  drawGrid();
};

canvas.addEventListener("click", (event) => {
  const { offsetX, offsetY } = event;

  const x = Math.floor(offsetX / squareSize);
  const y = Math.floor(offsetY / squareSize);

  const sameCoordinateIndex = squares.findIndex(
    (square) => square.x === x && square.y === y
  );

  if (sameCoordinateIndex !== -1) {
    squares.splice(sameCoordinateIndex, 1);
  }
  squares.push({ x, y, color: pixelColor });

  render();
});

colorsEl.forEach((colorEl) => {
  colorEl.addEventListener("click", () => {
    document
      .querySelector(`.color[data-color="${pixelColor}"]`)
      .classList.remove("active");

    const newColor = colorEl.getAttribute("data-color");
    colorEl.classList.add("active");

    pixelColor = newColor;
  });
});

render();
