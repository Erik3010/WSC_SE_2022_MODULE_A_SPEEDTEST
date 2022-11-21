const spotlightContainer = document.querySelector(".spotlight-container");
const spotlight = document.querySelector(".spotlight");
const scaleFactor = 15;
let spotlightSize = 100;

const updateSpotlight = ({ y, x }) => {
  const { top, left, width, height } =
    spotlightContainer.getBoundingClientRect();

  const newX = ((x - left) / width) * 100;
  const newY = ((y - top) / height) * 100;

  spotlight.style.backgroundImage = `radial-gradient(circle at ${newX}% ${newY}%, transparent 5px, rgba(0,0,0,0.85) ${spotlightSize}px)`;
};

spotlightContainer.addEventListener("mousemove", (event) => {
  const { clientX, clientY } = event;

  updateSpotlight({ x: clientX, y: clientY });
});

spotlightContainer.addEventListener("wheel", (event) => {
  const { deltaY, clientY, clientX } = event;
  const direction = Math.sign(deltaY);

  if (direction === -1 && spotlightSize <= 10) return;
  spotlightSize += scaleFactor * direction;

  updateSpotlight({ x: clientX, y: clientY });
});
