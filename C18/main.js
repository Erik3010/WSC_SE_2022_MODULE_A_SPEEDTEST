const imageWrapper = [...document.querySelectorAll(".image-wrapper")];

const generateCloseButton = (callback) => {
  const closeButton = document.createElement("div");

  closeButton.classList.add("close-button");
  closeButton.innerHTML = "×";

  closeButton.addEventListener("click", callback);

  return closeButton;
};

const generateImagePreview = (img) => {
  const imagePreviewWrapper = document.createElement("div");
  imagePreviewWrapper.classList.add("image-preview");

  const imagePreview = document.createElement("img");
  imagePreview.setAttribute("src", img.getAttribute("src"));

  imagePreviewWrapper.appendChild(imagePreview);

  return imagePreviewWrapper;
};

const generateNavigationButton = (prevCb, nextCb) => {
  const controls = document.createElement("div");
  controls.classList.add("controls");

  const leftBtn = document.createElement("button");
  const rightBtn = document.createElement("button");

  leftBtn.classList.add("btn-left");
  rightBtn.classList.add("btn-right");

  leftBtn.innerHTML = "‹";
  rightBtn.innerHTML = "›";

  leftBtn.addEventListener("click", prevCb);
  rightBtn.addEventListener("click", nextCb);

  controls.appendChild(leftBtn);
  controls.appendChild(rightBtn);

  return controls;
};

imageWrapper.forEach((imgWrapper, index) => {
  imgWrapper.addEventListener("click", () => {
    const overlayEl = document.createElement("div");
    overlayEl.classList.add("overlay");

    overlayEl.setAttribute("data-current", index);

    overlayEl.addEventListener("click", (event) => {
      if (event.target !== overlayEl) return;
      overlayEl.remove();
    });

    const image = imgWrapper.querySelector("img");
    const previewImage = generateImagePreview(image);
    const closeButton = generateCloseButton(() => overlayEl.remove());
    const navigationButton = generateNavigationButton(
      () => {
        const currentIndex = Number(overlayEl.getAttribute("data-current"));
        if (currentIndex === 0) return;

        const prevIdx = currentIndex - 1;
        overlayEl.setAttribute("data-current", prevIdx);

        const prevImg = imageWrapper[prevIdx].querySelector("img");

        previewImage
          .querySelector("img")
          .setAttribute("src", prevImg.getAttribute("src"));
      },
      () => {
        const currentIndex = Number(overlayEl.getAttribute("data-current"));
        if (currentIndex === imageWrapper.length - 1) return;

        const nextIdx = currentIndex + 1;
        overlayEl.setAttribute("data-current", nextIdx);

        const nextImg = imageWrapper[nextIdx].querySelector("img");

        previewImage
          .querySelector("img")
          .setAttribute("src", nextImg.getAttribute("src"));
      }
    );

    overlayEl.appendChild(closeButton);
    overlayEl.appendChild(previewImage);
    overlayEl.appendChild(navigationButton);

    document.body.appendChild(overlayEl);
  });
});
