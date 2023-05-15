import romanConverter from "./roman-converter.js";

const valueEl = document.querySelector("#value");
valueEl.addEventListener("input", (event) => {
  const value = event.target.value;
  const result = romanConverter(value);

  console.log(result);
});
