const digiButtons = document.querySelectorAll(".digicode-button:not(.led)");
const led = document.querySelector(".led");

let code = "";
const expectedCode = "6789";

const beepAudio = new Audio("./assets/beep.mp3");
const successAudio = new Audio("./assets/success.mp3");

const handleButtonClick = (button) => {
  code += button.textContent;
  beepAudio.play();

  const last4Code = code.substring(code.length - 4);
  if (expectedCode === last4Code) {
    led.classList.add("on");
    successAudio.play();
  }
};

digiButtons.forEach((button) => {
  button.addEventListener("click", handleButtonClick.bind(this, button));
});
