import Alpine from 'alpinejs';
import AOS from 'aos';
import 'aos/dist/aos.css';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import Typed from 'typed.js';

window.Alpine = Alpine;
Alpine.start();

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {

  // ============================================
  // SMOOTH SCROLL (Lenis)
  // ============================================
  const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
  });

  function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
  }
  requestAnimationFrame(raf);

  // Sync Lenis with GSAP ScrollTrigger
  lenis.on('scroll', ScrollTrigger.update);

  // ============================================
  // AOS - SCROLL ANIMATIONS
  // ============================================
  AOS.init({
    duration: 800,
    easing: 'ease-out-cubic',
    once: true,
    offset: 60,
    delay: 0,
  });

  // ============================================
  // CUSTOM CURSOR
  // ============================================
  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const cursorDot = document.createElement('div');
    cursorDot.className = 'cursor-dot';
    document.body.appendChild(cursorDot);

    document.addEventListener('mousemove', (e) => {
      cursorDot.style.transform = `translate(${e.clientX}px, ${e.clientY}px) translate(-50%, -50%)`;
    });
  }

  // ============================================
  // TYPED.JS - HERO TYPING ANIMATION
  // ============================================
  const typedEl = document.querySelector('#typed-roles');
  if (typedEl) {
    new Typed('#typed-roles', {
      strings: [
        'Backend Developer',
        'AI Integration Engineer',
        'Automation Builder',
        'DevOps Enthusiast',
        'Game Dev Hobbyist',
      ],
      typeSpeed: 60,
      backSpeed: 30,
      backDelay: 1800,
      loop: true,
      smartBackspace: true,
    });
  }

  // ============================================
  // GSAP - HERO ENTRANCE
  // ============================================
  const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
  heroTl
    .from('.hero-badge',    { y: 20, opacity: 0, duration: 0.6 })
    .from('.hero-sub',      { y: 20, opacity: 0, duration: 0.6 }, '-=0.4')
    .from('.hero-title',    { y: 30, opacity: 0, duration: 0.8 }, '-=0.4')
    .from('.hero-callname', { y: 20, opacity: 0, duration: 0.6 }, '-=0.5')
    .from('.hero-desc',     { y: 20, opacity: 0, duration: 0.6 }, '-=0.4')
    .from('.hero-buttons',  { y: 20, opacity: 0, duration: 0.6 }, '-=0.4')
    .from('.hero-avatar',   { scale: 0.8, opacity: 0, duration: 0.9, ease: 'back.out(1.4)' }, '-=0.7')
    .from('.stat-chip',     { x: 30, opacity: 0, stagger: 0.1, duration: 0.5 }, '-=0.4');

  // ============================================
  // GSAP - PARALLAX HERO BACKGROUND
  // ============================================
  gsap.to('.hero-grid', {
    yPercent: 30,
    ease: 'none',
    scrollTrigger: {
      trigger: '#hero',
      start: 'top top',
      end: 'bottom top',
      scrub: true,
    },
  });

  gsap.to('.hero-glow-bg', {
    scale: 1.3,
    opacity: 0.4,
    ease: 'none',
    scrollTrigger: {
      trigger: '#hero',
      start: 'top top',
      end: 'bottom top',
      scrub: true,
    },
  });

  // ============================================
  // GSAP - SKILL BARS
  // ============================================
  document.querySelectorAll('.skill-bar-fill').forEach((bar) => {
    const target = bar.dataset.target || '0';
    gsap.fromTo(bar,
      { width: '0%' },
      {
        width: target + '%',
        duration: 1.4,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: bar,
          start: 'top 85%',
        },
      }
    );
  });

  // ============================================
  // GSAP - SECTION TITLE REVEAL
  // ============================================
  document.querySelectorAll('.reveal-title').forEach((title) => {
    gsap.from(title, {
      y: 40,
      opacity: 0,
      duration: 0.9,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: title,
        start: 'top 85%',
      },
    });
  });

  // ============================================
  // NAVBAR - SCROLL BEHAVIOR
  // ============================================
  const navbar = document.querySelector('#navbar');
  let lastScrollY = window.scrollY;

  if (navbar) {
    window.addEventListener('scroll', () => {
      const currentScrollY = window.scrollY;

      if (currentScrollY > 50) {
        navbar.classList.add('navbar-scrolled');
      } else {
        navbar.classList.remove('navbar-scrolled');
      }

      lastScrollY = currentScrollY;
    });
  }

  // ============================================
  // ACTIVE NAV LINK ON SCROLL
  // ============================================
  const sections = document.querySelectorAll('section[id]');
  const navLinks = document.querySelectorAll('.nav-link');

  sections.forEach((section) => {
    ScrollTrigger.create({
      trigger: section,
      start: 'top 50%',
      end: 'bottom 50%',
      onToggle: (self) => {
        if (self.isActive) {
          navLinks.forEach((link) => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${section.id}`) {
              link.classList.add('active');
            }
          });
        }
      },
    });
  });

  // ============================================
  // SMOOTH SCROLL FOR ANCHOR LINKS
  // ============================================
  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const target = link.getAttribute('href');
      if (target === '#') return;
      const el = document.querySelector(target);
      if (el) {
        e.preventDefault();
        lenis.scrollTo(el, { offset: -80 });
      }
    });
  });

  // ============================================
  // CONTACT FORM - toast notification helper
  // ============================================
  function showToast(type, title, message) {
    const existing = document.querySelector('.contact-toast');
    if (existing) existing.remove();

    const isSuccess = type === 'success';

    const toast = document.createElement('div');
    toast.className = 'contact-toast contact-toast--' + type;
    toast.innerHTML = `
      <div class="contact-toast__icon">
        ${isSuccess
          ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg>'
          : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>'
        }
      </div>
      <div class="contact-toast__body">
        <p class="contact-toast__title">${title}</p>
        <p class="contact-toast__message">${message}</p>
      </div>
      <button class="contact-toast__close" aria-label="Close">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    `;

    document.body.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('contact-toast--visible'));

    const dismiss = () => {
      toast.classList.remove('contact-toast--visible');
      toast.addEventListener('transitionend', () => toast.remove(), { once: true });
    };

    toast.querySelector('.contact-toast__close').addEventListener('click', dismiss);
    setTimeout(dismiss, 5000);
  }

  // ============================================
  // CONTACT FORM - real email via fetch
  // ============================================
  const form = document.querySelector('#contact-form');
  if (form) {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      const original = btn.innerHTML;
      btn.innerHTML = '<span>Sending…</span>';
      btn.disabled = true;

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          headers: { 'Accept': 'application/json' },
          body: new FormData(form),
        });

        if (res.ok) {
          form.reset();
          showToast('success', 'Message Sent!', "Thanks for reaching out — I'll get back to you within 24 hours.");
        } else {
          const json = await res.json().catch(() => ({}));
          showToast('error', 'Failed to Send', json.message || 'Something went wrong. Please try again or email me directly.');
          console.error('Contact form error:', json);
        }
      } catch (err) {
        showToast('error', 'Failed to Send', 'A network error occurred. Please check your connection and try again.');
        console.error('Contact form error:', err);
      }

      btn.innerHTML = original;
      btn.disabled = false;
    });
  }
});
