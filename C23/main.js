const firstThumb = document.querySelector(".thumb-1");
const secondThumb = document.querySelector(".thumb-2");
const mainTrack = document.querySelector(".range-slider");
const activeTrack = document.querySelector(".active-track");

const max = 1000;
const min = 0;
const step = 50;
const totalStep = max / step;

const { width: trackWidth } = mainTrack.getBoundingClientRect();
const move = trackWidth / totalStep;

const isMouseDown = { first: false, second: false };

firstThumb.addEventListener("mousedown", () => (isMouseDown.first = true));
secondThumb.addEventListener("mousedown", () => (isMouseDown.second = true));

window.addEventListener("mouseup", () => {
  isMouseDown.first = false;
  isMouseDown.second = false;
});

const updateActiveTrack = () => {
  const { left } = mainTrack.getBoundingClientRect();
  const firstThumbRect = firstThumb.getBoundingClientRect();
  const secondThumbRect = secondThumb.getBoundingClientRect();

  activeTrack.style.left = firstThumbRect.left - left + "px";
  activeTrack.style.width = secondThumbRect.right - firstThumbRect.left + "px";
};

window.addEventListener("mousemove", (event) => {
  if (!Object.values(isMouseDown).filter(Boolean).length) return;

  const { clientX } = event;

  const thumb = isMouseDown.first ? firstThumb : secondThumb;
  const opposite = isMouseDown.first ? secondThumb : firstThumb;

  const { left } = mainTrack.getBoundingClientRect();
  const oppositeThumbRect = opposite.getBoundingClientRect();

  let x, selector;
  if (isMouseDown.first) {
    selector = ".left";
    x = Math.max(min, Math.min(oppositeThumbRect.left - left, clientX - left));
  } else {
    selector = ".right";
    x = Math.max(
      oppositeThumbRect.right - left,
      Math.min(trackWidth, clientX - left)
    );
  }

  const position = Math.round(x / move);
  thumb.style.left = `${position * move}px`;

  document.querySelector(selector).innerHTML = `$ ${position * 50}`;

  updateActiveTrack();
});

const setInitialTrack = (firstValue, secondValue) => {
  const firstValuePos = (firstValue / max) * trackWidth;
  const secondValuePos = (secondValue / max) * trackWidth;

  firstThumb.style.left = `${firstValuePos}px`;
  secondThumb.style.left = `${secondValuePos}px`;

  updateActiveTrack();

  document.querySelector(".left").innerHTML = `$ ${firstValue}`;
  document.querySelector(".right").innerHTML = `$ ${secondValue}`;
};
setInitialTrack(400, 600);
