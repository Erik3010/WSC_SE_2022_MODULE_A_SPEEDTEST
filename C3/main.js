const tests = [
  { input: true, expected: "boolean" },
  { input: 123, expected: "number" },
  { input: 123n, expected: "bigint" },
  { input: "abc", expected: "string" },
  { input: [1, 2, 3, 4], expected: "array" },
  { input: { a: 1, b: 2 }, expected: "object" },
  { input: /d/, expected: "regexp" },
  { input: null, expected: "null" },
  { input: undefined, expected: "undefined" },
];

const getType = (value) => {
  return Object.prototype.toString.call(value).slice(8, -1).toLowerCase();
};

for (const [index, test] of tests.entries()) {
  console.log(getType(tests[index].input));
}
