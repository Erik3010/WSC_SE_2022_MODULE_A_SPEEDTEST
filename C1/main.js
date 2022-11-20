const btnSearch = document.querySelector("#btn-search");
const paragraphText = document.querySelector("#paragraph");
const search = document.querySelector("#search");

const randomColor = () => {
  const color = { r: null, g: null, b: null };

  for (const key of Object.keys(color)) {
    color[key] = Math.floor(Math.random() * 256);
  }

  return `rgb(${color["r"]}, ${color["g"]}, ${color["b"]})`;
};

const wrapWithSpan = (word, color) => {
  const searchString = search.value;

  const startIndex = word.indexOf(searchString);
  const leading = word.substr(0, startIndex);
  const highlight = word.substr(startIndex, searchString.length);
  const trailing = word.substr(startIndex + searchString.length);

  return `${leading}<span style="background: ${color}">${highlight}</span>${trailing}`;
};

btnSearch.addEventListener("click", () => {
  const texts = paragraphText.textContent.split(" ");
  const searchString = search.value;

  const color = randomColor();
  const newText = texts.reduce((paragraph, text) => {
    const word =
      text.indexOf(searchString) !== -1 ? wrapWithSpan(text, color) : text;

    return `${paragraph} ${word}`;
  }, "");

  paragraphText.innerHTML = newText;
});
