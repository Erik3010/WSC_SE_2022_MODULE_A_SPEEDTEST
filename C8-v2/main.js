const fireworkContainer = document.querySelector(".firework-container");

const random = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;
const randomRGB = () => random(0, 255);

const createFirework = ({ x, y }) => {
  const firework = document.createElement("div");
  firework.classList.add("firework");

  firework.style.top = `${y}px`;
  firework.style.left = `${x}px`;

  const randomColor = `rgba(${randomRGB()}, ${randomRGB()}, ${randomRGB()}, 0.75)`;
  const fireworkInner = document.createElement("div");
  fireworkInner.classList.add("firework-inner");
  fireworkInner.style.background = randomColor;

  firework.appendChild(fireworkInner);

  firework.addEventListener("animationend", () => firework.remove());

  return firework;
};

const generateFirework = () => {
  const { width, height } = fireworkContainer.getBoundingClientRect();

  const fireworkSize = 90;
  const firework = createFirework({
    x: random(0, width - fireworkSize),
    y: random(0, height - fireworkSize),
  });
  fireworkContainer.appendChild(firework);

  setTimeout(generateFirework, 100);
};

window.onload = generateFirework;
