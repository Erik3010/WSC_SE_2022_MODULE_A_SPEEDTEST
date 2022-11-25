const firstThumb = document.querySelector(".thumb-1");
const secondThumb = document.querySelector(".thumb-2");
const mainTrack = document.querySelector(".range-slider");
const activeTrack = document.querySelector(".active-track");

const max = 1000;
const min = 0;
const step = 50;

const isMouseDown = { first: false, second: false };

firstThumb.addEventListener("mousedown", (event) => {
  isMouseDown.first = true;
});
secondThumb.addEventListener("mousedown", (event) => {
  isMouseDown.second = true;
});

window.addEventListener("mouseup", () => {
  isMouseDown.first = false;
  isMouseDown.second = false;
});

window.addEventListener("mousemove", (event) => {
  if (!Object.values(isMouseDown).filter(Boolean).length) return;

  const { clientX } = event;

  const thumb = isMouseDown.first ? firstThumb : secondThumb;
  const opposite = isMouseDown.first ? secondThumb : firstThumb;

  const { width, left } = mainTrack.getBoundingClientRect();
  const oppositeThumb = opposite.getBoundingClientRect();

  const totalStep = max / step;
  const move = width / totalStep;

  let x, selector;
  if (isMouseDown.first) {
    selector = ".left";
    x = Math.max(min, Math.min(oppositeThumb.left - left, clientX - left));
  } else {
    selector = ".right";
    x = Math.max(oppositeThumb.right - left, Math.min(width, clientX - left));
  }
  //   const x = Math.max(min, Math.min(width, clientX - left));

  const multiplication = Math.round(x / move);

  thumb.style.left = `${multiplication * move}px`;

  document.querySelector(selector).innerHTML = "$ " + multiplication * 50;

  activeTrack.style.left =
    firstThumb.getBoundingClientRect().left - left + "px";

  activeTrack.style.width =
    secondThumb.getBoundingClientRect().right -
    firstThumb.getBoundingClientRect().left +
    "px";
});
