const comments = [...document.querySelectorAll(".comment")];
const btnRating = document.querySelector(".btn-rating");
const summaryEl = document.querySelector(".summary");

const likeCountEl = document.querySelector(".like-count");
const unlikeCountEl = document.querySelector(".unlike-count");

const summary = { likeCount: 0, unlikeCount: 0 };

comments.forEach((comment) => {
  const likeButton = comment.querySelector(".btn-like.like");
  const unlikeButton = comment.querySelector(".btn-like.unlike");

  likeButton.addEventListener("click", () => {
    if (likeButton.classList.contains("active")) {
      likeButton.classList.remove("active");
      summary["likeCount"] -= 1;
    } else {
      unlikeButton.classList.contains("active") &&
        (summary["unlikeCount"] -= 1);
      summary["likeCount"] += 1;

      likeButton.classList.add("active");
      unlikeButton.classList.remove("active");
    }
  });

  unlikeButton.addEventListener("click", () => {
    if (unlikeButton.classList.contains("active")) {
      unlikeButton.classList.remove("active");
      summary["unlikeCount"] -= 1;
    } else {
      likeButton.classList.contains("active") && (summary["likeCount"] -= 1);
      summary["unlikeCount"] += 1;

      unlikeButton.classList.add("active");
      likeButton.classList.remove("active");
    }
  });
});

btnRating.addEventListener("click", () => {
  summaryEl.classList.toggle("active");

  likeCountEl.innerHTML = summary["likeCount"];
  unlikeCountEl.innerHTML = summary["unlikeCount"];
});
