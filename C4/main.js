const btnRender = document.querySelector(".btn-render");
const contentEl = document.querySelector("#content");
const paragraphEls = [...contentEl.querySelectorAll("*")];

const newLineSeparator = "\n\n";

const historyMarked = [];

const highlightText = ({ start, end, texts, paragraphIndex, markedText }) => {
  const textArr = markedText.split(newLineSeparator);

  const result = [];
  for (const [index, text] of textArr.entries()) {
    const currentText = texts[index + paragraphIndex];

    const startIndex = index === 0 ? start : 0;
    const trailingIndex =
      index === textArr.length - 1 ? end : start + text.length;

    const leading = currentText.substring(0, startIndex);
    const highlightText = currentText.substring(startIndex, trailingIndex);
    const trailing = currentText.substring(trailingIndex);

    const newText = `${leading}<mark data-start="${startIndex}">${highlightText}</mark>${trailing}`;
    paragraphEls[index + paragraphIndex].innerHTML = newText;

    result.push({ paragraph: index + paragraphIndex, text: newText });
  }

  return result;
};

btnRender.addEventListener("click", () => {
  const selection = getSelection();
  const selectionText = selection.toString();

  if (selection.baseNode === null) return;

  // console.log(contentEl.innerHTML);
  // console.log(selection);
  // return;

  for (const [index, paragraphEl] of paragraphEls.entries()) {
    const baseNode = selection.baseNode.parentElement;
    const focusNode = selection.focusNode.parentElement;
    const prevSibling = selection.baseNode.previousSibling;

    const baseNodeIndex = paragraphEls.indexOf(baseNode);
    const focusNodeIndex = paragraphEls.indexOf(focusNode);
    const map = {
      [baseNodeIndex]: baseNode,
      [focusNodeIndex]: focusNode,
    };

    const currentSelectedNode = map[Math.min(baseNodeIndex, focusNodeIndex)];
    if (currentSelectedNode !== paragraphEl) continue;

    const { startOffset: start, endOffset: end } = selection.getRangeAt(0);
    let additionalStartIndex = 0;
    if (prevSibling !== null) {
      const siblingStart = Number(prevSibling.getAttribute("data-start"));
      additionalStartIndex = siblingStart + prevSibling.textContent.length;
    }

    const newText = highlightText({
      start: start + additionalStartIndex,
      end: end + additionalStartIndex,
      texts: paragraphEls.map((el) => el.textContent),
      paragraphIndex: index,
      markedText: selectionText,
    });

    // console.log(newText);

    historyMarked.push({
      paragraph: index,
      text: selectionText,
      start: selection.baseOffset,
      end: selection.focusOffset - 1,
    });
  }

  getSelection().empty();
});
