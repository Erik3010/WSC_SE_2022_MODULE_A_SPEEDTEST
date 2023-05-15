const spotlightContainer = document.querySelector(".spotlight-container");
const spotlight = document.querySelector(".spotlight");

const scaleFactor = 5;
let spotlightSize = 60;

const updateSpotlight = ({ x, y }) => {
  spotlight.style.width = `${spotlightSize}px`;

  spotlight.style.top = `${y - spotlightSize / 2}px`;
  spotlight.style.left = `${x - spotlightSize / 2}px`;
};

const handleMouseMove = (event) => {
  event.stopPropagation();
  const { clientX, clientY } = event;
  const { top, left } = spotlightContainer.getBoundingClientRect();

  updateSpotlight({ x: clientX - left, y: clientY - top });
};

const handleScroll = ({ deltaY, clientX, clientY }) => {
  const direction = Math.sign(deltaY);

  const { top, left } = spotlightContainer.getBoundingClientRect();
  if (direction < 0 && spotlightSize <= 10) return;

  spotlightSize += scaleFactor * direction;
  updateSpotlight({ x: clientX - left, y: clientY - top });
};

spotlightContainer.addEventListener("mousemove", handleMouseMove);
spotlightContainer.addEventListener("wheel", handleScroll);
