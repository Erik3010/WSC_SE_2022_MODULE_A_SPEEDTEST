const reviewListsContainer = document.querySelector(".review-lists");
const averageRatingElement = document.querySelector(".average-rating");

const getData = async () => {
  let rating = 0;
  const data = await (await fetch("./data.json")).json();

  const html = data
    .sort((a, b) => new Date(a.created_at) - new Date(b.created_at))
    .reduce((html, item) => {
      const starsString = Array(item.rating)
        .fill(null)
        .map(() => "⭐")
        .join("");

      rating += item.rating;

      const componentString = `
      <div class="review">
        <div class="review-header">
          <div class="review-name">${item.author_name}</div>
          ${item.is_certified ? '<span class="badge">Certified</span>' : ""}
        </div>
        <div class="review-star">${starsString}</div>
        <div class="review-description">
          ${item.description}
        </div>
      </div>
      `;

      return item.is_published ? html + componentString : html;
    }, "");

  reviewListsContainer.innerHTML = html;
  averageRatingElement.innerHTML = Math.round(
    rating / data.filter((item) => item.is_published).length
  );
};

getData();
