const random = ([min, max]) => {
  return Math.floor(Math.random() * (max - min + 1)) + min;
};
const COLORS = [
  "#7f53c4",
  "#9869c5",
  "#dc7fc2",
  "#e7a6cb",
  "#a9b9c9",
  "#d5e5cb",
  "#70c2c6",
  "#6de4cc",
  "#66dac8",
];

class RainbowTrail {
  constructor({ canvas }) {
    this.canvas = canvas;
    this.ctx = this.canvas.getContext("2d");

    this.particles = [];
    this.maxParticles = 20;

    this.isMouseInCanvas = false;
    this.mouse = { x: 0, y: 0 };
  }
  init() {
    this.registerListener();

    this.render();
  }
  registerListener() {
    this.canvas.addEventListener("mousemove", (event) => {
      const { offsetX, offsetY } = event;
      this.mouse = { x: offsetX, y: offsetY };
    });
    this.canvas.addEventListener("mouseover", () => {
      this.isMouseInCanvas = true;
    });
    this.canvas.addEventListener("mouseleave", () => {
      this.isMouseInCanvas = false;
    });
  }
  draw() {
    this.particles.forEach((particle, index) => {
      particle.draw();
      if (particle.size <= 0) {
        this.particles.splice(index, 1);
      }
    });
  }
  render() {
    this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

    this.draw();

    if (this.isMouseInCanvas) {
      this.particles.push(
        new Particle({
          ctx: this.ctx,
          x: this.mouse.x,
          y: this.mouse.y,
          color: COLORS[Math.floor(Math.random() * COLORS.length)],
        })
      );
    }

    // // console.log(this.particles);
    // if (this.particles.length > this.maxParticles) {
    //   this.particles.shift();
    //   // this.particles.slice(1);
    // }

    // requestAnimationFrame(this.render.bind(this));
    setTimeout(this.render.bind(this), 1000 / 60);
  }
}

class Particle {
  constructor({ ctx, x, y, color }) {
    this.ctx = ctx;

    this.x = x + random([-30, 30]);
    this.y = y + random([-30, 30]);

    this.angle = random([0, 2 * Math.PI]);

    this.velocityY = Math.sin(this.angle);
    this.velocityX = Math.cos(this.angle);

    this.size = random([10, 15]);
    this.color = color;
    this.alpha = 1;
  }
  draw() {
    this.ctx.save();
    this.ctx.globalAlpha = this.alpha;
    this.ctx.beginPath();
    this.ctx.arc(this.x, this.y, this.size, 0, 2 * Math.PI);
    this.ctx.fillStyle = this.color;
    this.ctx.fill();
    this.ctx.closePath();
    this.ctx.restore();

    this.update();
  }
  update() {
    this.y += this.velocityY;
    this.x += this.velocityX;

    this.alpha -= 0.03;
    this.size = Math.max(0, this.size - 0.4);
  }
}

const canvas = document.querySelector("#canvas");
const rainbowTrail = new RainbowTrail({ canvas });
rainbowTrail.init();
