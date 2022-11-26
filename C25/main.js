const width = 50;
const height = 50;

window.addEventListener("click", (event) => {
  const { clientX, clientY } = event;

  const element = document.createElement("div");
  element.classList.add("circle");

  element.style.width = `${width}px`;
  element.style.height = `${height}px`;

  element.style.top = `${clientY - height / 2}px`;
  element.style.left = `${clientX - width / 2}px`;

  element.addEventListener("animationend", () => element.remove());

  document.body.appendChild(element);
});
