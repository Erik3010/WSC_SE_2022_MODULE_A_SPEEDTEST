const cards = [...document.querySelectorAll(".card")];

let isMouseDown = false;

let draggingCard = null;
let hiddenCard = null;

const handleCardMouseDown = (event, card) => {
  const { clientX, clientY } = event;

  isMouseDown = true;

  draggingCard = card.cloneNode(true);
  hiddenCard = card;

  card.style.visibility = "hidden";

  draggingCard.classList.add("dragging");
  document.body.appendChild(draggingCard);

  moveCard({ x: clientX, y: clientY });
};
const handleCardMouseMove = (event) => {
  if (!isMouseDown) return;

  const { clientX, clientY } = event;

  document.body.style.overflow = "hidden";

  moveCard({ x: clientX, y: clientY });
};
const handleCardMouseUp = (event) => {
  isMouseDown = false;

  draggingCard.remove();
  draggingCard = null;

  hiddenCard.style.visibility = "visible";
  hiddenCard = null;
};

cards.forEach((card) => {
  card.addEventListener("mousedown", (event) =>
    handleCardMouseDown(event, card)
  );
  window.addEventListener("mousemove", (event) => handleCardMouseMove(event));
  window.addEventListener("mouseup", handleCardMouseUp);
});

const moveCard = ({ x, y }) => {
  const { width, height } = draggingCard.getBoundingClientRect();

  draggingCard.style.left = `${x - width / 2}px`;
  draggingCard.style.top = `${y - height / 2}px`;
};
