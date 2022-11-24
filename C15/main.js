const modeSelect = document.querySelector("#mode-select");
const mode = document.querySelector("#mode");

modeSelect.addEventListener("change", (event) => {
  if (event.target.value === "light") {
    document.body.classList.remove("dark");
    mode.innerHTML = "Light";
  } else {
    document.body.classList.add("dark");
    mode.innerHTML = "Night";
  }
});
