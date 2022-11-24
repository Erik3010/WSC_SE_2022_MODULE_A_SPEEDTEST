const buttons = [...document.querySelectorAll("button")];

buttons.forEach((button) => {
  const width = 100;
  const height = 100;

  button.addEventListener("click", ({ offsetX, offsetY }) => {
    const ripple = document.createElement("div");

    ripple.classList.add("ripple");

    ripple.style.width = `${width}px`;
    ripple.style.height = `${height}px`;
    ripple.style.top = `${offsetY - width / 2}px`;
    ripple.style.left = `${offsetX - width / 2}px`;

    ripple.addEventListener("animationend", () => ripple.remove());

    button.appendChild(ripple);
  });
});
