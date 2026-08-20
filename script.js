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

  /* ---- slider navigation buttons (galeri & berita) ---- */
  document.querySelectorAll('.slider-nav-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = btn.getAttribute('data-target');
      const dir = btn.getAttribute('data-dir');
      const track = document.getElementById(targetId);
      if (!track) return;
      
      const card = track.querySelector('.galeri-item, .berita-card');
      const cardWidth = card ? (card.offsetWidth + 20) : 340;
      const scrollStep = cardWidth * 1.5;
      
      const maxScroll = track.scrollWidth - track.clientWidth;
      
      if (dir === 'next') {
        if (track.scrollLeft >= maxScroll - 15) {
          // Loop back to start if already at the end
          track.scrollTo({ left: 0, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: scrollStep, behavior: 'smooth' });
        }
      } else {
        if (track.scrollLeft <= 15) {
          // Loop to end if at start
          track.scrollTo({ left: maxScroll, behavior: 'smooth' });
        } else {
          track.scrollBy({ left: -scrollStep, behavior: 'smooth' });
        }
      }
    });
  });

  /* ---- drag-to-scroll for slider tracks ---- */
  document.querySelectorAll('.slider-track').forEach(slider => {
    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    let hasDragged = false;

    slider.addEventListener('mousedown', (e) => {
      isDown = true;
      hasDragged = false;
      slider.classList.add('dragging');
      startX = e.pageX - slider.offsetLeft;
      scrollLeft = slider.scrollLeft;
    });

    slider.addEventListener('mouseleave', () => {
      isDown = false;
      slider.classList.remove('dragging');
    });

    slider.addEventListener('mouseup', () => {
      isDown = false;
      slider.classList.remove('dragging');
    });

    slider.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - slider.offsetLeft;
      const walk = (x - startX) * 1.4;
      if (Math.abs(walk) > 6) {
        hasDragged = true;
      }
      slider.scrollLeft = scrollLeft - walk;
    });

    slider.addEventListener('click', (e) => {
      if (hasDragged) {
        e.stopPropagation();
        e.preventDefault();
        hasDragged = false;
      }
    }, true);
  });

  /* ---- gallery lightbox ---- */
  const lightbox = document.getElementById('lightbox');
  const lightboxFrame = document.getElementById('lightboxFrame');
  const lightboxCap = document.getElementById('lightboxCap');
  const lightboxClose = document.getElementById('lightboxClose');

  document.querySelectorAll('.galeri-item').forEach(item => {
    item.addEventListener('click', (e) => {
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