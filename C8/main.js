const random = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

class Fireworks {
  constructor({ canvas }) {
    this.canvas = canvas;
    this.ctx = this.canvas.getContext("2d");

    this.fireworks = [];
  }
  init() {
    this.generateFireworks();
    this.render();
  }
  generateFireworks() {
    this.fireworks.push(
      new Firework({
        ctx: this.ctx,
        x: random(50, this.canvas.width - 50),
        y: random(50, this.canvas.height - 50),
      })
    );

    setTimeout(this.generateFireworks.bind(this), 100);
  }
  draw() {
    this.ctx.beginPath();
    this.ctx.rect(0, 0, this.canvas.width, this.canvas.height);
    this.ctx.fillStyle = "#000";
    this.ctx.fill();
    this.ctx.closePath();

    // // const gradient = this.ctx.createLinearGradient(100, 100, 200, 105);
    // // gradient.addColorStop(0, "rgba(0,0,0,0)");
    // // gradient.addColorStop(0.5, "rgba(255,255,255,0.5)");
    // // gradient.addColorStop(1, "rgba(0,0,0,0)");
    // const gradient = this.ctx.createRadialGradient(100, 100, 0, 100, 100, 50);
    // gradient.addColorStop(0, "rgba(255,255,255,1)");
    // gradient.addColorStop(1, "rgba(0,0,0,0)");
    // // this.ctx.beginPath();
    // // this.ctx.moveTo(100, 100);
    // // this.ctx.lineTo(150, 100);
    // // this.ctx.strokeStyle = gradient;
    // // this.ctx.lineWidth = 3;
    // // this.ctx.stroke();
    // // this.ctx.closePath();

    // this.ctx.beginPath();
    // this.ctx.moveTo(-100, 100);
    // this.ctx.lineTo(150, 100);
    // this.ctx.strokeStyle = gradient;
    // this.ctx.lineWidth = 3;
    // this.ctx.stroke();
    // this.ctx.closePath();

    // asdasd
    // this.ctx.save();
    // this.ctx.translate(100, 100);
    // const gradient = this.ctx.createRadialGradient(0, 0, 0, 0, 0, 30);
    // gradient.addColorStop(0, "rgba(255,255,255,1)");
    // gradient.addColorStop(1, "rgba(0,0,0,0)");

    // this.ctx.beginPath();
    // this.ctx.moveTo(0, 0);
    // this.ctx.lineTo(50, 0);
    // this.ctx.strokeStyle = gradient;
    // this.ctx.lineWidth = 3;
    // this.ctx.stroke();
    // this.ctx.closePath();
    // this.ctx.restore();

    let x1 = 100;
    let y1 = 100;
    let a = (2 * Math.PI) / 4;
    let radius = 50;
    const gradient = this.ctx.createRadialGradient(x1, y1, 0, x1, y1, 30);
    gradient.addColorStop(0, "rgba(255,255,255,1)");
    gradient.addColorStop(1, "rgba(0,0,0,0)");
    for (let i = 0; i < 4; i++) {
      let xx = Math.cos(a * i);
      let yy = Math.sin(a * i);

      this.ctx.beginPath();
      this.ctx.moveTo(x1, y1);
      this.ctx.lineTo(x1 + xx * radius, y1 + yy * radius);
      //   this.ctx.strokeStyle = "#fff";
      this.ctx.strokeStyle = gradient;
      this.ctx.lineWidth = 3;
      this.ctx.stroke();
      this.ctx.closePath();
    }

    this.ctx.beginPath();
    this.ctx.arc(x1, y1, 3, 0, 2 * Math.PI);
    this.ctx.fillStyle = "rgba(255,255,255,0.7)";
    this.ctx.fill();
    this.ctx.closePath();

    // this.ctx.beginPath();
    // this.ctx.moveTo(100, 100);
    // this.ctx.lineTo(150, 100);
    // this.ctx.strokeStyle = gradient;
    // this.ctx.lineWidth = 3;
    // this.ctx.stroke();
    // this.ctx.closePath();

    // this.fireworks.forEach((firework, index) => {
    //   firework.draw();
    //   if (firework.radius <= 0) {
    //     this.fireworks.splice(index, 1);
    //   }
    // });
  }
  render() {
    this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);

    this.draw();

    requestAnimationFrame(this.render.bind(this));
  }
}

class Firework {
  constructor({ ctx, x, y }) {
    this.ctx = ctx;
    this.x = x;
    this.y = y;

    this.particles = [];

    this.segment = 8;

    this.radius = random(20, 30);

    this.init();
  }
  init() {
    const fullAngle = 2 * Math.PI;
    for (let i = 0; i < this.segment; i++) {
      const x = Math.cos((fullAngle / this.segment) * i);
      const y = Math.sin((fullAngle / this.segment) * i);

      this.particles.push({ x: this.x, y: this.y, velocityX: x, velocityY: y });
    }
  }
  draw() {
    this.particles.forEach((particle) => {
      this.ctx.beginPath();
      this.ctx.moveTo(particle.x, particle.y);
      this.ctx.lineTo(
        particle.x + this.radius * particle.velocityX,
        particle.y + this.radius * particle.velocityY
      );
      //   this.ctx.arc(particle.x, particle.y, 5, 0, 2 * Math.PI);
      this.ctx.fillStyle = "#fff";
      this.ctx.strokeStyle = "#fff";
      this.ctx.closePath();
      this.ctx.fill();
      this.ctx.stroke();
    });

    this.update();
  }
  update() {
    this.particles.forEach((particle) => {
      particle.x += particle.velocityX;
      particle.y += particle.velocityY;
    });

    this.radius -= 0.5;
  }
}

const canvas = document.querySelector("canvas");
const fireworks = new Fireworks({ canvas });
fireworks.init();
