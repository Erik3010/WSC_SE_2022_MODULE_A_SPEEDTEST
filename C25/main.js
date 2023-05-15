const width = 80;
const height = 80;

const cursor = document.querySelector(".cursor");

const handleCursor = ({ clientX, clientY }) => {
  cursor.style.top = `${clientY}px`;
  cursor.style.left = `${clientX}px`;
};

const handleCursorClick = ({ clientX, clientY }) => {
  const circle = document.createElement("div");

  circle.classList.add("circle");

  circle.style.width = `${width}px`;
  circle.style.height = `${height}px`;

  circle.style.top = `${clientY - height / 2}px`;
  circle.style.left = `${clientX - width / 2}px`;

  circle.addEventListener("animationend", () => circle.remove());

  document.body.appendChild(circle);
};

window.addEventListener("mousemove", handleCursor);
window.addEventListener("click", handleCursorClick);
