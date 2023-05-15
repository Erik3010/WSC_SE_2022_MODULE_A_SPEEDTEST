import romanConverter from "./roman-converter.js";

const valueEl = document.querySelector("#value");
const resultEl = document.querySelector(".result p");

valueEl.addEventListener("input", (event) => {
  const value = event.target.value;
  const result = romanConverter(value);

  resultEl.innerHTML = result;
});
