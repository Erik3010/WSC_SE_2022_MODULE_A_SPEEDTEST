const getPage = async (pageName) => {
  const root = document.querySelector("#app");
  const result = await (await fetch(`./pages/${pageName}`)).text();

  const dom = new DOMParser().parseFromString(result, "text/html");
  const content = dom.querySelector("body").innerHTML;

  root.innerHTML = content;

  const links = [...document.querySelectorAll("a")];
  links.forEach((link) => {
    link.addEventListener("click", (event) => {
      event.preventDefault();

      const target = link.getAttribute("href");
      getPage(target);

      window.history.pushState(null, null, target);
    });
  });
};

getPage("a.html");

window.addEventListener("popstate", async () => {
  const target = window.location.href.slice(-6);
  await getPage(target.includes(".html") ? target : "a.html");
});
