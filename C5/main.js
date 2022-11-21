const btnConvert = document.querySelector("#btn-convert");
const inputColor = document.querySelector("#color");

const colorTypeEl = document.querySelector("#color-type");
const colorHexEl = document.querySelector("#color-hex");
const colorRgbEl = document.querySelector("#color-rgb");

const successResult = document.querySelector("#success-result");
const errorResult = document.querySelector("#error-result");

const isValidHEX = (value) => /^#(?:[A-Fa-f0-9]{3}){1,2}$/.test(value);
const isValidRGB = (value) => /^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/.test(value);

const normalizeHex = (hex) =>
  hex.replace(
    /^#?([a-f\d])([a-f\d])([a-f\d])$/i,
    (m, r, g, b) => "#" + r + r + g + g + b + b
  );

const rgb2hex = (rgb) =>
  "#" + rgb.map((color) => color.toString(16).padStart(2, "0")).join("");
const hex2rgb = (hex) => {
  const hexColor = hex.substring(1);
  const split2Character = hexColor.match(/.{2}/g);
  return (
    "rgb(" + split2Character.map((color) => parseInt(color, 16)).join(",") + ")"
  );
};

btnConvert.addEventListener("click", () => {
  const color = {
    rgb: null,
    hex: null,
  };

  if (isValidHEX(inputColor.value) || isValidRGB(inputColor.value)) {
    if (isValidHEX(inputColor.value)) {
      const hex = normalizeHex(inputColor.value);
      color["hex"] = hex;
      color["rgb"] = hex2rgb(hex);
      colorTypeEl.innerText = "HEX";
    } else if (isValidRGB(inputColor.value)) {
      color["rgb"] = inputColor.value;
      color["hex"] = rgb2hex(inputColor.value.match(/\d+/g).map(Number));
      colorTypeEl.innerText = "RGB";
    }

    errorResult.style.display = "none";
    successResult.style.display = "block";

    colorHexEl.innerText = color["hex"];
    colorRgbEl.innerText = color["rgb"];
  } else {
    errorResult.style.display = "block";
    successResult.style.display = "none";
  }
});
