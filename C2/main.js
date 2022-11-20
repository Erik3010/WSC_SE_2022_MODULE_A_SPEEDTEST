const spotlightContainer = document.querySelector(".spotlight-container");
const spotlight = document.querySelector(".spotlight");
const scaleFactor = 5;

const moveSpotlight = ({ y, x }) => {
  const { top, left } = spotlightContainer.getBoundingClientRect();
  const { width, height } = spotlight.getBoundingClientRect();

  const newX = x - left;
  const newY = y - top;

  spotlight.style.top = `${newY - height / 2}px`;
  spotlight.style.left = `${newX - width / 2}px`;
};

spotlightContainer.addEventListener("mousemove", (event) => {
  const { clientX, clientY } = event;
  moveSpotlight({ x: clientX, y: clientY });
});

spotlightContainer.addEventListener("wheel", (event) => {
  const { deltaY, clientY, clientX } = event;

  const direction = Math.sign(deltaY);

  const { width } = spotlight.getBoundingClientRect();
  if (direction === -1 && width <= 10) return;

  const newWidth = width + direction * scaleFactor;
  spotlight.style.width = `${newWidth}px`;

  moveSpotlight({ x: clientX, y: clientY });
});
