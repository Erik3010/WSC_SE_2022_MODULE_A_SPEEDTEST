const root = document.querySelector("#app");

root.style.position = "relative";
root.style.width = "100%";
root.style.height = "100%";

const random = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

const randomColor = () =>
  `rgb(${random(0, 255)}, ${random(0, 255)}, ${random(0, 255)})`;

const drawBubble = ({ x, y }) => {
  const bubble = document.createElement("div");

  bubble.style.position = "absolute";

  bubble.style.width = "100px";
  bubble.style.height = "100px";

  bubble.style.top = `${y}px`;
  bubble.style.left = `${x}px`;

  bubble.style.backgroundColor = randomColor();
  bubble.style.borderRadius = "100%";

  root.appendChild(bubble);
};

const generateBubbles = () => {
  const bubbles = [];

  const width = 100;
  const height = 100;

  for (let i = 0; i < 10; i++) {
    let x, y, overlappedBubble;
    do {
      x = random(0, window.innerWidth - width);
      y = random(0, window.innerHeight - height);

      overlappedBubble = bubbles.filter(
        (bubble) =>
          x + width > bubble.x &&
          x < bubble.x + width &&
          y + height > bubble.y &&
          y < bubble.y + height
      );
    } while (overlappedBubble.length > 0);

    bubbles.push({ x, y });
    drawBubble({ x, y });
  }
};

generateBubbles();
