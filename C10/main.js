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

const resizeText = ({ originalText, currentText, textareaWidth }) => {
  let counter = 0;
  let leftCounter = 0;
  let rightCounter = 0;

  let textWidth = Math.round(measureText(currentText));

  while (textWidth >= textareaWidth) {
    const mid = Math.floor(originalText.length / 2);

    const leading = originalText.substring(0, mid - leftCounter);
    const trailing = originalText.substring(mid + rightCounter);

    newText = `${leading}...${trailing}`;
    textWidth = measureText(newText);

    counter++;
    if (counter % 2 === 0) {
      leftCounter++;
    } else {
      rightCounter++;
    }
  }

  return newText;
};

let prevWidth = textarea.clientWidth;
new ResizeObserver(() => {
  // console.log(prevWidth, textarea.clientWidth);
  prevWidth = textarea.clientWidth;

  const originalText = textarea.getAttribute("data-text");

  const paddingX =
    parseFloat(textareaComputedStyle.paddingLeft) +
    parseFloat(textareaComputedStyle.paddingRight);
  const textareaWidth = textarea.clientWidth - paddingX;

  let textWidth = Math.round(measureText(textarea.value));
  let newText = originalText;

  let counter = 0;
  let leftCounter = 0;
  let rightCounter = 0;

  let isResized = false;

  while (textWidth >= textareaWidth) {
    console.log(textWidth, textareaWidth);
    isResized = true;
    const mid = Math.floor(originalText.length / 2);

    const leading = originalText.substring(0, mid - leftCounter);
    const trailing = originalText.substring(mid + rightCounter);

    newText = `${leading}...${trailing}`;
    textWidth = measureText(newText);

    counter++;
    if (counter % 2 === 0) {
      leftCounter++;
    } else {
      rightCounter++;
    }
  }
  isResized && (textarea.value = newText);
}).observe(textarea);
