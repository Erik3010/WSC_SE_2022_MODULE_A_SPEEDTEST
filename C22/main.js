const lists = [...document.querySelectorAll(".list")];
const cards = [...document.querySelectorAll(".card")];

let isMouseDown = false;

let draggingCard = null;
let selectedCard = null;

const isColliding = (a, b) => {};

const handleCardMouseDown = (event, card) => {
  const { clientX, clientY } = event;

  isMouseDown = true;

  draggingCard = card.cloneNode(true);
  selectedCard = card;

  card.style.visibility = "hidden";

  draggingCard.classList.add("dragging");

  draggingCard.addEventListener("mouseup", () => {
    isMouseDown = false;

    draggingCard.remove();
    draggingCard = null;

    selectedCard.style.visibility = "visible";
    selectedCard = null;
  });

  document.body.appendChild(draggingCard);

  moveCard({ x: clientX, y: clientY });
};
const handleCardMouseMove = (event) => {
  if (!isMouseDown) return;

  const { clientX, clientY } = event;

  document.body.style.overflow = "hidden";

  moveCard({ x: clientX, y: clientY });

  lists.forEach((list) => {
    const listRect = list.getBoundingClientRect();
  });
};

cards.forEach((card) => {
  card.addEventListener("mousedown", (event) =>
    handleCardMouseDown(event, card)
  );
  window.addEventListener("mousemove", (event) => handleCardMouseMove(event));
});

const moveCard = ({ x, y }) => {
  const { width, height } = draggingCard.getBoundingClientRect();

  draggingCard.style.left = `${x - width / 2}px`;
  draggingCard.style.top = `${y - height / 2}px`;
};
