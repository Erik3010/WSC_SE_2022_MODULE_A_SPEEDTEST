const romanMap = [
  { symbol: "M", value: 1000 },
  { symbol: "CM", value: 900 },
  { symbol: "D", value: 500 },
  { symbol: "CD", value: 400 },
  { symbol: "C", value: 100 },
  { symbol: "XC", value: 90 },
  { symbol: "L", value: 50 },
  { symbol: "XL", value: 40 },
  { symbol: "X", value: 10 },
  { symbol: "IX", value: 9 },
  { symbol: "V", value: 5 },
  { symbol: "IV", value: 4 },
  { symbol: "I", value: 1 },
];

const numberToRoman = (number) => {
  let result = "";

  for (let i = 0; i < romanMap.length; i++) {
    const { symbol, value } = romanMap[i];
    const count = Math.floor(number / value);

    number -= count * value;
    result += symbol.repeat(count);
  }

  return result;
};

const romanToNumber = (roman) => {
  let result = 0;
  let prevValue = 0;

  for (let i = roman.length - 1; i >= 0; i--) {
    const { value } = romanMap.find((r) => r.symbol === roman[i]);

    result += value * (value >= prevValue ? 1 : -1);
    prevValue = value;
  }

  return result;
};

const romanConverter = (value) => {
  if (isNaN(value)) return romanToNumber(value);
  return numberToRoman(value);
};

export default romanConverter;
