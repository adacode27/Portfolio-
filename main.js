'use strict';

/* ---- THEME TOGGLE ---- */
(function initTheme() {
  const saved = localStorage.getItem('theme') || 'dark';
  if (saved === 'light') document.body.classList.add('light-mode');
})();

document.getElementById('themeToggle')?.addEventListener('click', () => {
  document.body.classList.toggle('light-mode');
  localStorage.setItem('theme', document.body.classList.contains('light-mode') ? 'light' : 'dark');
});

/* ---- LOADER ---- */
window.addEventListener('load', () => {
  setTimeout(() => {
    document.getElementById('loader').classList.add('hidden');
    initReveal();
    animateSkills();
    animateStats();
  }, 800);
});

/* ---- CURSOR (disabled) ---- */
// Custom cursor removed — using system default
/*
const cursor = document.getElementById('cursor');
const cursorDot = document.getElementById('cursorDot');
let mouseX = 0, mouseY = 0, curX = 0, curY = 0;

document.addEventListener('mousemove', e => {
  mouseX = e.clientX; mouseY = e.clientY;
  cursorDot.style.left = mouseX + 'px';
  cursorDot.style.top  = mouseY + 'px';
});

function animateCursor() {
  curX += (mouseX - curX) * 0.15;
  curY += (mouseY - curY) * 0.15;
  cursor.style.left = curX + 'px';
  cursor.style.top  = curY + 'px';
  requestAnimationFrame(animateCursor);
}
animateCursor();

document.querySelectorAll('a,button,.project-card,.skill-card,.rdot').forEach(el => {
  el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
  el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
});
*/

/* ---- NAVBAR ---- */
window.addEventListener('scroll', () => {
  document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
  document.getElementById('backTop').classList.toggle('visible', window.scrollY > 400);
});

/* ---- MOBILE MENU ---- */
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
const mobileOverlay = document.getElementById('mobileOverlay');

function openMobile() {
  mobileMenu.classList.add('open');
  mobileOverlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeMobileMenu() {
  mobileMenu.classList.remove('open');
  mobileOverlay.classList.remove('open');
  document.body.style.overflow = '';
}

hamburger.addEventListener('click', openMobile);
mobileOverlay.addEventListener('click', closeMobileMenu);
document.getElementById('mobileClose').addEventListener('click', closeMobileMenu);
document.querySelectorAll('.mobile-link').forEach(l => l.addEventListener('click', closeMobileMenu));

/* ---- TYPED TEXT ---- */
const roles = [
  'Computer Engineering Student',
  'Frontend Developer',
  'Phone Technician',
  'Video Editor',
  'Graphic Designer'
];
let roleIdx = 0, charIdx = 0, isDeleting = false;
const typedEl = document.getElementById('typedText');

function typeEffect() {
  if (!typedEl) return;
  const current = roles[roleIdx];
  if (isDeleting) {
    typedEl.textContent = current.substring(0, charIdx--);
    if (charIdx < 0) { isDeleting = false; roleIdx = (roleIdx + 1) % roles.length; setTimeout(typeEffect, 400); return; }
    setTimeout(typeEffect, 50);
  } else {
    typedEl.textContent = current.substring(0, charIdx++);
    if (charIdx > current.length) { isDeleting = true; setTimeout(typeEffect, 1800); return; }
    setTimeout(typeEffect, 80);
  }
}
setTimeout(typeEffect, 1000);

/* ---- BACK TO TOP ---- */
document.getElementById('backTop').addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

/* ---- SMOOTH SCROLL ---- */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
  });
});

/* ---- REVEAL ON SCROLL ---- */
function initReveal() {
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el => obs.observe(el));
}

/* ---- SKILL BARS ---- */
function animateSkills() {
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.skill-fill').forEach(bar => { bar.style.width = bar.dataset.width + '%'; });
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.2 });
  const grid = document.getElementById('skillsGrid');
  if (grid) obs.observe(grid);
}

/* ---- SKILL TABS ---- */
document.querySelectorAll('.skill-tab').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('.skill-tab').forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    const cat = tab.dataset.cat;
    document.querySelectorAll('.skill-card').forEach(card => {
      card.classList.toggle('hidden', cat !== 'all' && card.dataset.cat !== cat);
    });
  });
});

/* ---- COUNTER ANIMATION ---- */
function animateStats() {
  const obs = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.stat-num').forEach(el => {
          const target = parseInt(el.dataset.target);
          let current = 0;
          const step = Math.ceil(target / 40);
          const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current + (target >= 100 ? '+' : '+');
            if (current >= target) clearInterval(timer);
          }, 40);
        });
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.5 });
  const stats = document.querySelector('.hero-stats');
  if (stats) obs.observe(stats);
}

/* ---- PROJECT FILTER ---- */
document.querySelectorAll('.pf-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.pf-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const cat = btn.dataset.pcat;
    document.querySelectorAll('.project-card').forEach(card => {
      card.classList.toggle('hidden', cat !== 'all' && card.dataset.pcat !== cat);
    });
  });
});

/* ---- REVIEWS SLIDER ---- */
const slides = document.querySelectorAll('.review-slide');
const dots   = document.querySelectorAll('.rdot');
let currentSlide = 0, sliderTimer;

function goToSlide(idx) {
  slides[currentSlide]?.classList.remove('active');
  dots[currentSlide]?.classList.remove('active');
  currentSlide = idx;
  slides[currentSlide]?.classList.add('active');
  dots[currentSlide]?.classList.add('active');
  resetSliderTimer();
}

function resetSliderTimer() {
  clearInterval(sliderTimer);
  if (slides.length > 1) sliderTimer = setInterval(() => goToSlide((currentSlide + 1) % slides.length), 5000);
}

document.getElementById('reviewPrev')?.addEventListener('click', () => goToSlide((currentSlide - 1 + slides.length) % slides.length));
document.getElementById('reviewNext')?.addEventListener('click', () => goToSlide((currentSlide + 1) % slides.length));
dots.forEach((dot, i) => dot.addEventListener('click', () => goToSlide(i)));
resetSliderTimer();

/* ---- STAR RATING ---- */
const stars = document.querySelectorAll('#starRating i');
const ratingInput = document.getElementById('ratingInput');
let selectedRating = 5;

function updateStars(val) {
  stars.forEach((s, i) => s.classList.toggle('dim', i >= val));
}
updateStars(5);

stars.forEach((star, i) => {
  star.addEventListener('mouseenter', () => updateStars(i + 1));
  star.addEventListener('mouseleave', () => updateStars(selectedRating));
  star.addEventListener('click', () => {
    selectedRating = i + 1;
    ratingInput.value = selectedRating;
    updateStars(selectedRating);
  });
});

/* ---- CONTACT FORM ---- */
document.getElementById('contactForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  const btn = e.target.querySelector('button[type="submit"]');
  const msg = document.getElementById('contactMsg');
  btn.disabled = true;
  btn.innerHTML = '<span>Sending...</span><i class="fa-solid fa-spinner fa-spin"></i>';

  try {
    const fd = new FormData(e.target);
    const res = await fetch('php/send_message.php', { method: 'POST', body: fd });
    const data = await res.json();
    msg.className = 'form-msg ' + (data.success ? 'success' : 'error');
    msg.textContent = data.message;
    if (data.success) e.target.reset();
  } catch {
    msg.className = 'form-msg error';
    msg.textContent = 'Network error. Please try again.';
  }

  btn.disabled = false;
  btn.innerHTML = '<span>Send Message</span><i class="fa-solid fa-paper-plane"></i>';
  setTimeout(() => { msg.className = 'form-msg'; msg.textContent = ''; }, 6000);
});

/* ---- REVIEW FORM ---- */
document.getElementById('reviewForm')?.addEventListener('submit', async e => {
  e.preventDefault();
  const btn = e.target.querySelector('button[type="submit"]');
  const msg = document.getElementById('reviewMsg');
  btn.disabled = true;

  try {
    const fd = new FormData(e.target);
    const res = await fetch('php/submit_review.php', { method: 'POST', body: fd });
    const data = await res.json();
    msg.className = 'form-msg ' + (data.success ? 'success' : 'error');
    msg.textContent = data.message;
    if (data.success) { e.target.reset(); updateStars(5); selectedRating = 5; ratingInput.value = 5; }
  } catch {
    msg.className = 'form-msg error';
    msg.textContent = 'Network error. Please try again.';
  }

  btn.disabled = false;
  setTimeout(() => { msg.className = 'form-msg'; msg.textContent = ''; }, 6000);
});
