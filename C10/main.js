const textarea = document.querySelector("#text");
const textareaComputedStyle = getComputedStyle(textarea);

const measureText = (text) => {
  const tempEl = document.createElement("div");

  tempEl.classList.add("temp-el");
  tempEl.innerHTML = text;

  document.body.append(tempEl);
  const { width } = tempEl.getBoundingClientRect();
  tempEl.remove();

  return width;
};
textarea.setAttribute("data-text", textarea.value);

let counter = 0;
let leftCounter = 0;
let rightCounter = 0;

const resizeText = ({
  originalText,
  currentText,
  textareaWidth,
  isResizeToSmall,
}) => {
  let textWidth = Math.round(measureText(currentText));
  const mid = Math.floor(originalText.length / 2);

  if (isResizeToSmall) {
    while (textWidth >= textareaWidth) {
      const leading = originalText.substring(0, mid - leftCounter);
      const trailing = originalText.substring(mid + rightCounter);

      newText = `${leading}...${trailing}`;
      textWidth = measureText(newText);

      if (textWidth < textareaWidth) break;
      counter++;
      if (counter % 2 === 0) {
        leftCounter++;
      } else {
        rightCounter++;
      }
    }
  } else {
    while (textWidth < textareaWidth) {
      if (counter <= 0) break;

      if (counter % 2 === 0) {
        leftCounter--;
      } else {
        rightCounter--;
      }
      counter--;

      const leading = originalText.substring(0, mid - leftCounter);
      const trailing = originalText.substring(mid + rightCounter);
      const ellipsis = counter <= 0 ? "" : "...";

      newText = `${leading}${ellipsis}${trailing}`;
      textWidth = measureText(newText);
    }
  }

  return newText;
};

let prevWidth = textarea.clientWidth;
new ResizeObserver(() => {
  const originalText = textarea.getAttribute("data-text");

  const paddingX =
    parseFloat(textareaComputedStyle.paddingLeft) +
    parseFloat(textareaComputedStyle.paddingRight);
  const textareaWidth = textarea.clientWidth - paddingX;

  const isResizeToSmall = prevWidth >= textarea.clientWidth;

  let textWidth = Math.round(measureText(textarea.value));
  let newText = resizeText({
    originalText,
    textareaWidth,
    isResizeToSmall,
    currentText: textarea.value,
  });
  textWidth !== newText && (textarea.value = newText);

  prevWidth = textarea.clientWidth;
}).observe(textarea);
