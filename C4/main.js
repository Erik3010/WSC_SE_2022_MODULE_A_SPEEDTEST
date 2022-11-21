const btnRender = document.querySelector(".btn-render");
const contentEl = document.querySelector("#content");
const paragraphEls = contentEl.querySelectorAll("*");

const newLineSeparator = "\n\n";

const markedText = [];

const highlightText = (els, startAtIndex, text, highlightText, start, end) => {
  const textArr = highlightText.split(newLineSeparator);

  const texts = [];
  for (const [index, txt] of textArr.entries()) {
    const currentText = els[index + startAtIndex].textContent;

    const startIndex = index === 0 ? start : 0;
    const trailingIndex =
      index === textArr.length - 1 ? end : start + txt.length;

    const leading = currentText.substring(0, startIndex);
    const markedText = currentText.substring(startIndex, trailingIndex);
    const trailing = currentText.substring(trailingIndex);

    const newText = `${leading}<mark>${markedText}</mark>${trailing}`;
    paragraphEls[index + startAtIndex].innerHTML = newText;

    texts.push(newText);
  }

  return texts;
};

btnRender.addEventListener("click", () => {
  const selection = getSelection();
  const selectionText = selection.toString();

  if (selection.baseNode === null) return;

  // console.log(selection, selectionText.split(newLineSeparator));
  for (const [index, paragraphEl] of paragraphEls.entries()) {
    const text = paragraphEl.textContent;

    const currentSelectedNode = selection.baseNode.parentElement;
    if (currentSelectedNode === paragraphEl) {
      const newText = highlightText(
        paragraphEls,
        index,
        text,
        selectionText,
        selection.baseOffset,
        selection.focusOffset
      );
      console.log(newText);
      // paragraphEl.innerHTML = newText;
    }
    // console.log(newText);

    // console.log(
    //   selection.baseNode.parentElement === paragraphEl,
    //   index,
    //   paragraphEl
    // );

    markedText.push({
      paragraph: index,
      text: selectionText,
      start: selection.baseOffset,
      end: selection.focusOffset - 1,
    });
  }

  // console.log(getSelection());
});
