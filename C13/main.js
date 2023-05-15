const editor = document.querySelector("#markdown-editor");
const preview = document.querySelector("#preview");

const parseMarkdown = (value) => {
  let result = "";

  value.split("\n").forEach((line) => {
    let string = line;

    if (/#{6} (.*)/g.test(string)) {
      string = string.replace(/#{6} (.*)/g, "<h6>$1</h6>");
    } else if (/#{5} (.*)/g.test(string)) {
      string = string.replace(/#{5} (.*)/g, "<h5>$1</h5>");
    } else if (/#{4} (.*)/g.test(string)) {
      string = string.replace(/#{4} (.*)/g, "<h4>$1</h4>");
    } else if (/#{3} (.*)/g.test(string)) {
      string = string.replace(/#{3} (.*)/g, "<h3>$1</h3>");
    } else if (/#{2} (.*)/g.test(string)) {
      string = string.replace(/#{2} (.*)/g, "<h2>$1</h2>");
    } else if (/#{1} (.*)/g.test(string)) {
      string = string.replace(/#{1} (.*)/g, "<h1>$1</h1>");
    } else if (/\*\*\s?([^\n]+)\*\*/g.test(string)) {
      string = string.replace(/\*\*\s?([^\n]+)\*\*/g, "<b>$1</b>");
    } else if (/^\s*---\s*$/g.test(string)) {
      string = string.replace(/^\s*---\s*$/g, "<hr>");
    } else if (/^\s*-\s(.*)$/gm.test(string)) {
      const matches = string.match(/^\s*-\s(.*)$/gm);
      console.log(matches.join("|"));
    } else if (/!\[([^\n]+)\] ?\(([^\n]+)\)/g.test(string)) {
      string = string.replace(
        /!\[([^\n]+)\] ?\(([^\n]+)\)/g,
        "<img src='$2' alt='$1'>"
      );
    } else if (/\[([^\n]+)\] ?\(([^\n]+)\)/g.test(string)) {
      string = string.replace(
        /\[([^\n]+)\] ?\(([^\n]+)\)/g,
        "<a href='$2'>$1</a>"
      );
    } else if (/([^\n]+\n?)/g.test(string)) {
      string = `<p>${string}</p>`;
    } else {
      string = "<br>";
    }

    result += string;
  });

  return result;
};

const handleEditorInput = () => {
  const result = parseMarkdown(editor.value);
  preview.innerHTML = result;

  //   console.log(result);
};

editor.addEventListener("input", handleEditorInput);
