const button = document.querySelector(".btn");

button.addEventListener("click", () => {
  button.classList.add("active");
  document
    .querySelectorAll(".particle")
    .forEach((particle) =>
      particle.addEventListener("animationend", () =>
        button.classList.remove("active")
      )
    );
});
