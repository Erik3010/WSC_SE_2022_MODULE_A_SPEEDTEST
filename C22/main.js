const lists = [...document.querySelectorAll(".list")];
const cards = [...document.querySelectorAll(".card")];

let isMouseDown = false;

let draggingCard = null;
let selectedCard = null;
let prevPosition = null;
let cardPlaceholder = null;
let listCardsCoordinate = [];

const selected = { list: null, card: null };

const mapAdjacent = {
  BOTTOM: "afterend",
  UP: "beforebegin",
};

const isColliding = (mouse, object) => {
  return (
    mouse.x > object.x &&
    mouse.x < object.x + object.width &&
    mouse.y > object.y &&
    mouse.y < object.y + object.height
  );
};

const handleCardMouseDown = (event, card) => {
  const { clientX, clientY } = event;

  isMouseDown = true;

  listCardsCoordinate = lists.map((list) => {
    const cards = [...list.querySelectorAll(".card")];
    return {
      rect: JSON.parse(JSON.stringify(list.getBoundingClientRect())),
      cards: cards.map((card) => ({
        rect: JSON.parse(JSON.stringify(card.getBoundingClientRect())),
      })),
    };
  });

  draggingCard = card.cloneNode(true);
  selectedCard = card;

  // card.remove();
  // card.style.visibility = "hidden";
  selectedCard.style.display = "none";

  draggingCard.classList.add("dragging");
  draggingCard.addEventListener("mouseup", () => {
    isMouseDown = false;

    const newCard = selectedCard;
    newCard.style.display = "block";

    if (selected.list !== null) {
      if (selected.card === null) {
        selected.list.querySelector(".list-content").appendChild(newCard);
      } else {
        selected.card.insertAdjacentElement(mapAdjacent[prevPosition], newCard);
      }

      // selectedCard.remove();
    }

    draggingCard.remove();
    draggingCard = null;

    // selectedCard.style.visibility = "visible";
    // selectedCard.style.display = "block";
    if (selected.list === null) selectedCard.style.display = "block";
    selectedCard = null;

    selected.list = null;
    selected.card = null;

    cardPlaceholder?.remove();
    cardPlaceholder = null;
  });

  document.body.appendChild(draggingCard);

  moveCard({ x: clientX, y: clientY });
};
const handleCardMouseMove = (event) => {
  if (!isMouseDown) return;

  const { clientX, clientY } = event;
  const position = { x: clientX, y: clientY };

  document.body.style.overflow = "hidden";

  moveCard(position);

  selected.list = null;
  selected.card = null;

  for (const [listIndex, list] of lists.entries()) {
    // const listRect = list.getBoundingClientRect();
    const listRect = listCardsCoordinate[listIndex].rect;
    if (!isColliding(position, listRect)) {
      continue;
    }

    selected.list = list;

    const placeholderCard = document.createElement("div");
    placeholderCard.classList.add("placeholder-card");

    const listCards = [...list.querySelectorAll(".card")];
    if (listCards.length === 0) {
      cardPlaceholder && cardPlaceholder.remove();
      list.querySelector(".list-content").appendChild(placeholderCard);
      listCardsCoordinate[listIndex].rect.height += 128;

      cardPlaceholder = placeholderCard;

      return;
    }

    for (const [cardIndex, card] of listCards.entries()) {
      const cardRect = listCardsCoordinate[listIndex].cards[cardIndex].rect;
      // const cardRect = card.getBoundingClientRect();
      if (!isColliding(position, cardRect)) {
        continue;
      }

      selected.card = card;

      const cardPosition =
        position.y > cardRect.top + cardRect.height / 2 ? "BOTTOM" : "UP";

      if (cardPosition !== prevPosition) {
        cardPlaceholder && cardPlaceholder.remove();

        card.insertAdjacentElement(mapAdjacent[cardPosition], placeholderCard);
        listCardsCoordinate[listIndex].rect.height += 128;

        cardPlaceholder = placeholderCard;
      }

      prevPosition = cardPosition;
    }
  }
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
