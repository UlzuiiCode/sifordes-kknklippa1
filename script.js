// SI KLIPPA — interaksi antarmuka
document.addEventListener('DOMContentLoaded', () => {

  /* ---- set --header-h so the hero fills exactly one screen ---- */
  const header = document.getElementById('siteHeader');
  function setHeaderHeight() {
    if (header) {
      document.documentElement.style.setProperty('--header-h', header.offsetHeight + 'px');
    }
  }
  setHeaderHeight();
  window.addEventListener('resize', setHeaderHeight);
  window.addEventListener('load', setHeaderHeight);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(setHeaderHeight);
  }

  /* ---- reveal on scroll ---- */
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });
    revealEls.forEach(el => io.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('in'));
  }

  /* ---- mobile menu ---- */
  const menuToggle = document.querySelector('.menu-toggle');
  const links = document.querySelector('.links');
  if (menuToggle && links) {
    menuToggle.addEventListener('click', () => links.classList.toggle('open'));
    links.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => links.classList.remove('open'));
    });
  }

  /* ---- FAQ accordion ---- */
  document.querySelectorAll('.faq-item').forEach(item => {
    const btn = item.querySelector('.faq-q');
    const answer = item.querySelector('.faq-a');
    btn.addEventListener('click', () => {
      const isOpen = item.getAttribute('data-open') === 'true';
      document.querySelectorAll('.faq-item').forEach(other => {
        other.setAttribute('data-open', 'false');
        other.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
      });
      if (!isOpen) {
        item.setAttribute('data-open', 'true');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  /* ---- gallery lightbox ---- */
  const lightbox = document.getElementById('lightbox');
  const lightboxFrame = document.getElementById('lightboxFrame');
  const lightboxCap = document.getElementById('lightboxCap');
  const lightboxClose = document.getElementById('lightboxClose');

  document.querySelectorAll('.galeri-item').forEach(item => {
    item.addEventListener('click', () => {
      const bg = item.style.backgroundImage;
      lightboxFrame.style.backgroundImage = bg;
      lightboxCap.textContent = item.dataset.caption || '';
      lightbox.classList.add('open');
    });
  });

  function closeLightbox() { lightbox.classList.remove('open'); }
  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightbox) {
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
  });

  /* ---- scroll-spy: active nav link follows scroll ---- */
  const navLinks = document.querySelectorAll('.links a:not(.btn-login)');
  const sectionIds = [];
  navLinks.forEach(a => {
    const hash = a.getAttribute('href');
    if (hash && hash.startsWith('#') && hash.length > 1) {
      sectionIds.push(hash.substring(1));
    }
  });

  if ('IntersectionObserver' in window && sectionIds.length) {
    let currentActive = '';

    const spyObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          currentActive = entry.target.id;
        }
      });
      // Update active class
      navLinks.forEach(a => {
        const hash = a.getAttribute('href');
        if (hash === '#' + currentActive) {
          a.classList.add('active');
        } else {
          a.classList.remove('active');
        }
      });
    }, {
      rootMargin: '-20% 0px -60% 0px',
      threshold: 0
    });

    sectionIds.forEach(id => {
      const section = document.getElementById(id);
      if (section) spyObserver.observe(section);
    });
  }

});