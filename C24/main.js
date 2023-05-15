const map = {
  a: "C",
  s: "D",
  d: "E",
  f: "F",
  j: "G",
  k: "A",
  l: "B",
};

const piano = Synth.createInstrument("piano");

window.addEventListener("keydown", (event) => {
  const { key } = event;
  const normalizedKey = key.toLowerCase();

  if (!Object.keys(map).includes(normalizedKey)) return;

  const soundFile = `${map[normalizedKey]}.mp3`;
  const keyElement = document.querySelector(
    `.note[data-note=${map[normalizedKey]}]`
  );

  keyElement.classList.add("active");

  piano.play(map[normalizedKey], 3, 2);
});

window.addEventListener("keyup", (event) => {
  const { key } = event;
  const normalizedKey = key.toLowerCase();

  if (!Object.keys(map).includes(normalizedKey)) return;

  const keyElement = document.querySelector(
    `.note[data-note=${map[normalizedKey]}]`
  );
  keyElement.classList.remove("active");
});
