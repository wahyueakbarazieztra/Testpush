/* ===================================
   APP.JS - Wahyu Akbar Aziz Saputra
   Personal Portfolio Website
   =================================== */

// ── Page Navigation ──────────────────────────────────────────
let currentPage = 'home';
let isTransitioning = false;

function showPage(pageName, linkEl) {
  if (isTransitioning || pageName === currentPage) return;
  isTransitioning = true;

  const overlay = document.getElementById('pageTransition');
  const allPages = document.querySelectorAll('.page');
  const allLinks = document.querySelectorAll('.nav-link');

  // Update active nav link
  allLinks.forEach(l => l.classList.remove('active'));
  if (linkEl) linkEl.classList.add('active');

  // Close mobile menu and reset hamburger state
  document.getElementById('navLinks').classList.remove('open');
  document.getElementById('hamburger').classList.remove('active');

  // Transition animation
  overlay.classList.remove('enter', 'exit');
  void overlay.offsetWidth; // force reflow
  overlay.classList.add('enter');

  setTimeout(() => {
    // Swap pages
    allPages.forEach(p => p.classList.remove('active'));
    const target = document.getElementById('page-' + pageName);
    if (target) target.classList.add('active');
    currentPage = pageName;

    // Scroll to top
    if (target) target.scrollTop = 0;

    // Animate skills bars if entering skills page
    if (pageName === 'skills') animateSkillBars();

    // Exit transition
    overlay.classList.remove('enter');
    void overlay.offsetWidth;
    overlay.classList.add('exit');

    setTimeout(() => {
      overlay.classList.remove('exit');
      isTransitioning = false;
    }, 380);
  }, 360);
}

// ── Hamburger Menu ────────────────────────────────────────────
function toggleMenu() {
  const navLinks = document.getElementById('navLinks');
  const hamburger = document.getElementById('hamburger');
  const isOpen = navLinks.classList.toggle('open');
  hamburger.classList.toggle('active', isOpen);
}

// ── Skill Bars Animation ──────────────────────────────────────
function animateSkillBars() {
  setTimeout(() => {
    document.querySelectorAll('.skill-bar-fill').forEach(bar => {
      const target = bar.getAttribute('data-width');
      bar.style.width = target + '%';
    });
  }, 200);
}

// ── Contact Form Handler ──────────────────────────────────────
function handleSubmit(e) {
  e.preventDefault();
  const btn = document.getElementById('submitBtn');
  const btnText = document.getElementById('btn-text');
  const form = document.getElementById('contactForm');
  const successMsg = document.getElementById('successMsg');

  // Loading state
  btn.disabled = true;
  btnText.textContent = '⏳ Mengirim...';
  btn.style.opacity = '0.7';

  setTimeout(() => {
    form.style.display = 'none';
    successMsg.classList.add('show');

    // Reset after 4 seconds
    setTimeout(() => {
      form.reset();
      form.style.display = 'flex';
      successMsg.classList.remove('show');
      btn.disabled = false;
      btnText.textContent = 'Kirim Pesan 🚀';
      btn.style.opacity = '1';
    }, 4000);
  }, 1500);
}

// ── Particles System ──────────────────────────────────────────
function initParticles() {
  const canvas = document.getElementById('particles-canvas');
  const ctx = canvas.getContext('2d');

  let W = canvas.width = window.innerWidth;
  let H = canvas.height = window.innerHeight;

  const particles = [];
  const PARTICLE_COUNT = 60;

  class Particle {
    constructor() { this.reset(); }
    reset() {
      this.x = Math.random() * W;
      this.y = Math.random() * H;
      this.size = Math.random() * 1.5 + 0.5;
      this.speedX = (Math.random() - 0.5) * 0.4;
      this.speedY = (Math.random() - 0.5) * 0.4;
      this.opacity = Math.random() * 0.6 + 0.1;
      this.life = 0;
      this.maxLife = Math.random() * 300 + 150;
      const colors = [
        'rgba(124,58,237,', 'rgba(6,182,212,', 'rgba(236,72,153,', 'rgba(168,85,247,'
      ];
      this.color = colors[Math.floor(Math.random() * colors.length)];
    }
    update() {
      this.x += this.speedX;
      this.y += this.speedY;
      this.life++;
      if (this.life > this.maxLife || this.x < 0 || this.x > W || this.y < 0 || this.y > H)
        this.reset();
    }
    draw() {
      const progress = this.life / this.maxLife;
      const alpha = this.opacity * Math.sin(progress * Math.PI);
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = this.color + alpha + ')';
      ctx.fill();
    }
  }

  for (let i = 0; i < PARTICLE_COUNT; i++) {
    const p = new Particle();
    p.life = Math.floor(Math.random() * p.maxLife);
    particles.push(p);
  }

  function animate() {
    ctx.clearRect(0, 0, W, H);
    particles.forEach(p => { p.update(); p.draw(); });

    // Draw connections
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 100) {
          const alpha = (1 - dist / 100) * 0.15;
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `rgba(124,58,237,${alpha})`;
          ctx.lineWidth = 0.5;
          ctx.stroke();
        }
      }
    }
    requestAnimationFrame(animate);
  }

  animate();

  window.addEventListener('resize', () => {
    W = canvas.width = window.innerWidth;
    H = canvas.height = window.innerHeight;
  });
}

// ── Navbar Scroll Effect ──────────────────────────────────────
function initNavbarEffect() {
  const page = document.getElementById('page-home');
  if (!page) return;
  page.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    if (page.scrollTop > 20) {
      nav.style.background = 'rgba(5, 7, 20, 0.95)';
    } else {
      nav.style.background = 'rgba(5, 7, 20, 0.7)';
    }
  });
}

// ── Mouse Parallax on Hero ────────────────────────────────────
function initParallax() {
  const heroPage = document.getElementById('page-home');
  const avatarWrapper = document.querySelector('.avatar-wrapper');

  if (!heroPage || !avatarWrapper) return;

  document.addEventListener('mousemove', (e) => {
    if (currentPage !== 'home') return;
    const x = (e.clientX / window.innerWidth - 0.5) * 20;
    const y = (e.clientY / window.innerHeight - 0.5) * 20;
    avatarWrapper.style.transform = `translate(${x * 0.4}px, ${y * 0.4}px)`;
  });
}

// ── Intersection Observer for Cards ──────────────────────────
function initCardAnimations() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  // Style all cards initially
  document.querySelectorAll('.glass-card, .timeline-card, .quote-card').forEach((card, i) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = `opacity 0.6s ease ${i * 0.08}s, transform 0.6s ease ${i * 0.08}s, background 0.35s, border-color 0.35s, box-shadow 0.35s`;
    observer.observe(card);
  });

  // Page visibility triggers
  document.querySelectorAll('.page').forEach(page => {
    const mutationObserver = new MutationObserver(() => {
      if (page.classList.contains('active')) {
        page.querySelectorAll('.glass-card, .timeline-card, .quote-card').forEach((card, i) => {
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, i * 80);
        });
      }
    });
    mutationObserver.observe(page, { attributes: true, attributeFilter: ['class'] });
  });
}

// ── Typing Effect for Hero ────────────────────────────────────
function initTypingEffect() {
  const element = document.querySelector('.hero-sub');
  if (!element) return;

  const original = element.textContent;
  element.textContent = '';

  let i = 0;
  function type() {
    if (i < original.length) {
      element.textContent += original[i++];
      setTimeout(type, 60);
    }
  }
  setTimeout(type, 800);
}

// ── Close Menu on Outside Click & Escape Key ─────────────────
function initMenuDismiss() {
  document.addEventListener('click', (e) => {
    const navLinks = document.getElementById('navLinks');
    const hamburger = document.getElementById('hamburger');
    if (navLinks.classList.contains('open') &&
        !navLinks.contains(e.target) &&
        !hamburger.contains(e.target)) {
      navLinks.classList.remove('open');
      hamburger.classList.remove('active');
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.getElementById('navLinks').classList.remove('open');
      document.getElementById('hamburger').classList.remove('active');
    }
  });
}
function initKeyboardNav() {
  const pages = ['home', 'about', 'skills', 'education', 'contact'];
  document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
      const idx = pages.indexOf(currentPage);
      if (idx < pages.length - 1) {
        const next = pages[idx + 1];
        showPage(next, document.getElementById('nav-' + next));
      }
    } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
      const idx = pages.indexOf(currentPage);
      if (idx > 0) {
        const prev = pages[idx - 1];
        showPage(prev, document.getElementById('nav-' + prev));
      }
    }
  });
}

// ── Touch Swipe Navigation ────────────────────────────────────
function initSwipeNav() {
  const pages = ['home', 'about', 'skills', 'education', 'contact'];
  let touchStartX = 0, touchStartY = 0;

  document.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
    touchStartY = e.changedTouches[0].screenY;
  }, { passive: true });

  document.addEventListener('touchend', (e) => {
    const dx = e.changedTouches[0].screenX - touchStartX;
    const dy = e.changedTouches[0].screenY - touchStartY;

    if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 60) {
      const idx = pages.indexOf(currentPage);
      if (dx < 0 && idx < pages.length - 1) {
        const next = pages[idx + 1];
        showPage(next, document.getElementById('nav-' + next));
      } else if (dx > 0 && idx > 0) {
        const prev = pages[idx - 1];
        showPage(prev, document.getElementById('nav-' + prev));
      }
    }
  }, { passive: true });
}

// ── Cursor Glow Effect ────────────────────────────────────────
function initCursorGlow() {
  const cursor = document.createElement('div');
  cursor.style.cssText = `
    position: fixed; pointer-events: none; z-index: 9999;
    width: 300px; height: 300px; border-radius: 50%;
    background: radial-gradient(circle, rgba(124,58,237,0.06) 0%, transparent 70%);
    transform: translate(-50%, -50%);
    transition: left 0.1s ease, top 0.1s ease;
  `;
  document.body.appendChild(cursor);

  document.addEventListener('mousemove', (e) => {
    cursor.style.left = e.clientX + 'px';
    cursor.style.top = e.clientY + 'px';
  });
}

// ── INITIALIZE ────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  initParticles();
  initNavbarEffect();
  initParallax();
  initCardAnimations();
  initTypingEffect();
  initMenuDismiss();
  initKeyboardNav();
  initSwipeNav();
  initCursorGlow();

  // Show initial page cards with animation
  setTimeout(() => {
    document.querySelectorAll('#page-home .glass-card').forEach((card, i) => {
      setTimeout(() => {
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      }, i * 100);
    });
  }, 300);

  console.log('%c🚀 Wahyu Akbar Aziz Saputra - Portfolio', 'color: #7c3aed; font-size: 16px; font-weight: bold;');
  console.log('%cNIM: 24.12.3365 | Sistem Informasi | AMIKOM', 'color: #06b6d4; font-size: 12px;');
});
