document.addEventListener('DOMContentLoaded', () => {
  initScrollReveals();
  initBackgroundParticles();
  initParallaxEffects();
});

/* Scroll reveals using IntersectionObserver */
function initScrollReveals() {
  const revealElements = document.querySelectorAll('.reveal');
  
  if ('IntersectionObserver' in window) {
    const observerOptions = {
      root: null,
      rootMargin: '0px',
      threshold: 0.15
    };
    
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
          observer.unobserve(entry.target); // Reveal once
        }
      });
    }, observerOptions);
    
    revealElements.forEach(el => {
      observer.observe(el);
    });
  } else {
    // Fallback: show everything immediately if observer not supported
    revealElements.forEach(el => {
      el.classList.add('revealed');
    });
  }
}

/* Floating light particles canvas in Hero section */
function initBackgroundParticles() {
  const canvas = document.getElementById('particles-canvas');
  if (!canvas) return;
  
  const ctx = canvas.getContext('2d');
  let animationFrameId;
  let particlesArray = [];
  
  // Set canvas size
  function setCanvasSize() {
    const rect = canvas.parentElement.getBoundingClientRect();
    canvas.width = rect.width;
    canvas.height = rect.height;
  }
  
  setCanvasSize();
  window.addEventListener('resize', () => {
    setCanvasSize();
    createParticles();
  });
  
  // Particle constructor
  class Particle {
    constructor() {
      this.reset();
    }
    
    reset() {
      this.x = Math.random() * canvas.width;
      this.y = Math.random() * canvas.height + canvas.height * 0.1; // start lower
      this.size = Math.random() * 3 + 1; // 1px to 4px
      this.speedY = -(Math.random() * 0.4 + 0.1); // float upwards slowly
      this.speedX = Math.random() * 0.2 - 0.1; // slow drift
      this.opacity = Math.random() * 0.5 + 0.1; // random soft opacity
      this.maxOpacity = this.opacity;
      this.fadeSpeed = Math.random() * 0.002 + 0.001;
      this.life = 0;
      this.maxLife = Math.random() * 1000 + 500;
    }
    
    update() {
      this.x += this.speedX;
      this.y += this.speedY;
      this.life++;
      
      // Fade out as it dies or approaches the top
      if (this.y < canvas.height * 0.1 || this.life > this.maxLife) {
        this.opacity -= 0.01;
        if (this.opacity <= 0) {
          this.reset();
          this.y = canvas.height - 10; // respawn at bottom
        }
      } else if (this.opacity < this.maxOpacity) {
        this.opacity += 0.005; // slowly fade in initially
      }
    }
    
    draw() {
      ctx.save();
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(230, 213, 184, ${this.opacity})`; // Warm Ivory / Gold light particles
      ctx.shadowBlur = this.size * 2;
      ctx.shadowColor = 'rgba(197, 168, 128, 0.4)';
      ctx.fill();
      ctx.restore();
    }
  }
  
  function createParticles() {
    particlesArray = [];
    const numberOfParticles = Math.floor((canvas.width * canvas.height) / 15000);
    for (let i = 0; i < Math.min(numberOfParticles, 80); i++) {
      particlesArray.push(new Particle());
    }
  }
  
  createParticles();
  
  function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    for (let i = 0; i < particlesArray.length; i++) {
      particlesArray[i].update();
      particlesArray[i].draw();
    }
    
    animationFrameId = requestAnimationFrame(animate);
  }
  
  animate();
}

/* Mouse-follow soft parallax effect */
function initParallaxEffects() {
  const hero = document.querySelector('.hero-wrapper');
  const bg = document.querySelector('.hero-background');
  
  if (!hero || !bg) return;
  
  hero.addEventListener('mousemove', (e) => {
    const width = window.innerWidth;
    const height = window.innerHeight;
    const mouseX = e.clientX - width / 2;
    const mouseY = e.clientY - height / 2;
    
    // Slow drifting offset
    const moveX = (mouseX / width) * 15; // max 15px drift
    const moveY = (mouseY / height) * 15;
    
    bg.style.transform = `scale(1.05) translate(${moveX}px, ${moveY}px)`;
  });
  
  // Set initial scale to allow movement
  bg.style.transform = 'scale(1.05)';
  bg.style.transition = 'transform 0.2s ease-out';
}
