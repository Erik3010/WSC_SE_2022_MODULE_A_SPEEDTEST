const map = {
  a: "do",
  s: "re",
  d: "mi",
  f: "fa",
  j: "sol",
  k: "la",
  l: "si",
};

window.addEventListener("keydown", (event) => {
  const { key } = event;
  const normalizedKey = key.toLowerCase();

  if (!Object.keys(map).includes(normalizedKey)) return;

  const soundFile = `${map[normalizedKey]}.mp3`;
  const keyElement = document.querySelector(
    `.note[data-tone=${map[normalizedKey]}]`
  );

  keyElement.classList.add("active");

  const audio = new Audio(`./sounds/${soundFile}`);
  audio.play();
});

window.addEventListener("keyup", (event) => {
  const { key } = event;
  const normalizedKey = key.toLowerCase();

  if (!Object.keys(map).includes(normalizedKey)) return;

  const keyElement = document.querySelector(
    `.note[data-tone=${map[normalizedKey]}]`
  );
  keyElement.classList.remove("active");
});
