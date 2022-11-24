const wordRank = (words) => {
  const highest = { text: "", score: 0 };

  const rank = words.split(" ").map((word) => {
    const totalNum = word
      .toLowerCase()
      .split("")
      .reduce((acc, char) => acc + (char.charCodeAt(0) - 96), 0);

    if (totalNum > highest.score) {
      highest.score = totalNum;
      highest.text = word;
    }

    return {
      word,
      totalNum,
    };
  });

  return highest;
};

console.log(wordRank("Hello world this is my website"));
console.log(wordRank("ab c"));
