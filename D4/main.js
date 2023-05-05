let page = 1;
let isFetching = false;
let lastPage = null;
const perPage = 5;

const getTeams = async (page = 1) =>
  await (await fetch(`get_teams.php?page=${page}&per_page=${perPage}`)).json();

const init = async () => {
  const { teams, last_page } = await getTeams();
  lastPage = last_page;
  renderTeams(teams);
};

const renderTeams = (teams) => {
  const teamContainer = document.querySelector(".team-container");
  const htmlString = teams.reduce((html, team) => {
    html += `
        <article class="card">
            <div class="card-logo">
                <img src="images/${team.logo}" alt="${team.code}" width="120" height="120">
            </div>
            <small>${team.code}</small>
            <h3>${team.name}</h3>
        </article>
    `;
    return html;
  }, "");

  teamContainer.innerHTML += htmlString;
};

const handleScroll = async () => {
  if (isFetching) return;

  const currentScroll = window.innerHeight + window.scrollY;
  const scrollHeight = document.documentElement.scrollHeight - 50;

  if (currentScroll >= scrollHeight && page !== lastPage) {
    isFetching = true;
    const { teams } = await getTeams(++page);
    renderTeams(teams);
    isFetching = false;
  }
};

window.addEventListener("scroll", handleScroll);
window.onload = init;
