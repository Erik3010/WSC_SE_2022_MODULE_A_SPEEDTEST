const editor = document.querySelector("#markdown-editor");
const preview = document.querySelector("#preview");

const parseMarkdown = (value) => {
  let result = value;

  // horizontal rule

  result = result.replace(/^\s*\n\-/gm, "<ul>\n-");
  result = result.replace(/^(\- .+)\s*\n([^\-])/gm, "$1\n</ul>\n\n$2");
  result = result.replace(/^\- (.+)/gm, "<li>$1</li>");

  result = result.replace(/---/g, "<hr>");

  // Replace line breaks
  // result = result.replace(/\n/g, "</p><p>");
  // result = "<p>" + result + "</p>";
  // result = result.replace(/\n{2,}/g, "</p><p>");
  // result = result.replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, "$1<br>");

  // heading
  result = result.replace(/#{6} (.+)/g, "<h6>$1</h6>");
  result = result.replace(/#{5} (.+)/g, "<h5>$1</h5>");
  result = result.replace(/#{4} (.+)/g, "<h4>$1</h4>");
  result = result.replace(/#{3} (.+)/g, "<h3>$1</h3>");
  result = result.replace(/#{2} (.+)/g, "<h2>$1</h2>");
  result = result.replace(/#{1} (.+)/g, "<h1>$1</h1>");

  // bold
  result = result.replace(/\*\*\s?([^\n]+)\*\*/g, "<b>$1</b>");

  // image
  result = result.replace(
    /!\[([^\n]+)\] ?\(([^\n]+)\)/g,
    "<img src='$2' alt='$1'>"
  );

  // link
  result = result.replace(/\[([^\n]+)\] ?\(([^\n]+)\)/g, "<a href='$2'>$1</a>");

  // paragraph and line break
  result = result.replace(/(.+)(\r\n|\r|\n)?/g, "<p>$1</p>");
  // result = `<p>${result}</p>`;
  // result = result.replace(/(\r\n|\r|\n)/g, "<br>");
  // result = result.replace(/^\s*(\n)?(.+)/g, "<p>$1</p>");

  return result;
};

const handleEditorInput = () => {
  const result = parseMarkdown(editor.value);
  preview.innerHTML = result;
};

editor.addEventListener("input", handleEditorInput);
