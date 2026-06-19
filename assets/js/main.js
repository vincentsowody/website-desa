// ============================================
// WEBSITE DESA - MAIN JAVASCRIPT
// ============================================

document.addEventListener('DOMContentLoaded', function () {

  // ---- NAVBAR TOGGLE (MOBILE) ----
  const navToggle = document.getElementById('navToggle');
  const navMenu   = document.getElementById('navMenu');
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', () => {
      const open = navMenu.classList.toggle('open');
      // Animasi hamburger → X
      navToggle.classList.toggle('open', open);
    });
    document.addEventListener('click', (e) => {
      if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
        navMenu.classList.remove('open');
        navToggle.classList.remove('open');
      }
    });
  }

  // ---- DROPDOWN TOUCH / MOBILE TAP ----
  document.querySelectorAll('.has-dropdown > .nav-link').forEach(link => {
    link.addEventListener('click', (e) => {
      if (window.innerWidth <= 768) {
        e.preventDefault();
        const parent  = link.parentElement;
        const dropdown = parent.querySelector('.dropdown');
        if (dropdown) dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
      }
    });
  });

  // ---- SEARCH TOGGLE (MOBILE) ----
  const searchToggle    = document.getElementById('searchToggle');
  const searchMobileRow = document.getElementById('searchMobileRow');
  if (searchToggle && searchMobileRow) {
    searchToggle.addEventListener('click', () => {
      const open = searchMobileRow.style.display === 'block' ? false : true;
      searchMobileRow.style.display = open ? 'block' : 'none';
      if (open) {
        const inp = searchMobileRow.querySelector('input');
        if (inp) inp.focus();
      }
    });
  }

  // ---- HAMBURGER ANIMATION ----
  // CSS handles it, just add/remove .open class on spans via CSS
  const style = document.createElement('style');
  style.textContent = `
    .navbar-toggle.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
    .navbar-toggle.open span:nth-child(2){opacity:0;transform:scaleX(0)}
    .navbar-toggle.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
    .navbar-toggle span{transition:all .3s}
  `;
  document.head.appendChild(style);

  // ---- NAVBAR SCROLL SHADOW ----
  const navbar = document.getElementById('navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 50);
    });
  }

  // ---- BACK TO TOP ----
  const backToTop = document.getElementById('backToTop');
  if (backToTop) {
    window.addEventListener('scroll', () => {
      backToTop.classList.toggle('visible', window.scrollY > 400);
    });
    backToTop.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // ---- LIGHTBOX (GALERI) ----
  const lightboxOverlay  = document.getElementById('lightboxOverlay');
  const lightboxImg      = document.getElementById('lightboxImg');
  const lightboxCaption  = document.getElementById('lightboxCaption');
  const lightboxClose    = document.getElementById('lightboxClose');
  const lightboxPrev     = document.getElementById('lightboxPrev');
  const lightboxNext     = document.getElementById('lightboxNext');
  let currentIndex = 0;
  let lightboxItems = [];

  document.querySelectorAll('.galeri-lightbox').forEach((item, index) => {
    lightboxItems.push({ src: item.dataset.src, caption: item.dataset.caption || '' });
    item.addEventListener('click', () => openLightbox(index));
  });

  function openLightbox(index) {
    if (!lightboxOverlay) return;
    currentIndex = index;
    updateLightbox();
    lightboxOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    if (!lightboxOverlay) return;
    lightboxOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }

  function updateLightbox() {
    if (!lightboxImg || !lightboxItems.length) return;
    const item = lightboxItems[currentIndex];
    lightboxImg.style.opacity = '0';
    lightboxImg.src = item.src;
    lightboxImg.onload = () => { lightboxImg.style.transition = 'opacity .25s'; lightboxImg.style.opacity = '1'; };
    if (lightboxCaption) lightboxCaption.textContent = item.caption;
  }

  if (lightboxClose) lightboxClose.addEventListener('click', closeLightbox);
  if (lightboxPrev) lightboxPrev.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + lightboxItems.length) % lightboxItems.length;
    updateLightbox();
  });
  if (lightboxNext) lightboxNext.addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % lightboxItems.length;
    updateLightbox();
  });
  if (lightboxOverlay) {
    lightboxOverlay.addEventListener('click', (e) => { if (e.target === lightboxOverlay) closeLightbox(); });
  }
  document.addEventListener('keydown', (e) => {
    if (!lightboxOverlay || !lightboxOverlay.classList.contains('active')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft' && lightboxPrev) lightboxPrev.click();
    if (e.key === 'ArrowRight' && lightboxNext) lightboxNext.click();
  });

  // ---- SMOOTH SCROLL ----
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', (e) => {
      const id = a.getAttribute('href');
      if (id === '#') return;
      const target = document.querySelector(id);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ---- COUNTER ANIMATION ----
  function animateCounters() {
    document.querySelectorAll('.counter').forEach(el => {
      const raw    = el.dataset.target || el.textContent.replace(/\D/g, '');
      const target = parseInt(raw, 10);
      if (isNaN(target)) return;
      let current = 0;
      const step  = Math.max(1, Math.ceil(target / 80));
      const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current.toLocaleString('id-ID');
        if (current >= target) clearInterval(timer);
      }, 16);
    });
  }

  const statsSection = document.querySelector('.stats-section');
  if (statsSection) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) { animateCounters(); observer.unobserve(entry.target); }
      });
    }, { threshold: 0.3 });
    observer.observe(statsSection);
  }

  // ---- ANIMATE ON SCROLL (cards, sections) ----
  const animateEls = document.querySelectorAll('.card, .stat-box, .pengumuman-item, .org-card, .dokumen-item');
  if ('IntersectionObserver' in window) {
    const aoObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          aoObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

    animateEls.forEach(el => {
      el.style.opacity = '0';
      el.style.transform = 'translateY(20px)';
      el.style.transition = 'opacity .45s ease, transform .45s ease';
      aoObserver.observe(el);
    });
  }

  // ---- FORM KONTAK (AJAX) ----
  const kontakForm = document.getElementById('kontakForm');
  if (kontakForm) {
    kontakForm.addEventListener('submit', async function (e) {
      e.preventDefault();
      const btn  = kontakForm.querySelector('[type="submit"]');
      const orig = btn.innerHTML;
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
      btn.disabled  = true;
      try {
        const res  = await fetch(kontakForm.action, { method: 'POST', body: new FormData(kontakForm) });
        const data = await res.json();
        showAlert(data.success ? 'success' : 'danger', data.message);
        if (data.success) kontakForm.reset();
      } catch (_) {
        showAlert('danger', 'Terjadi kesalahan. Silakan coba lagi.');
      }
      btn.innerHTML = orig;
      btn.disabled  = false;
    });
  }

  function showAlert(type, msg) {
    let el = document.getElementById('formAlert');
    if (!el) { el = document.createElement('div'); el.id = 'formAlert'; kontakForm.prepend(el); }
    el.className = `alert alert-${type}`;
    el.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${msg}`;
    el.style.display = 'flex';
    setTimeout(() => { el.style.display = 'none'; }, 6000);
  }

  // ---- GALERI FILTER ----
  document.querySelectorAll('.galeri-filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.galeri-filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const cat = this.dataset.cat;
      document.querySelectorAll('.galeri-filter-item').forEach(item => {
        item.style.display = (cat === 'all' || item.dataset.cat === cat) ? 'block' : 'none';
      });
    });
  });

  // ---- IMAGE LAZY LOAD FALLBACK ----
  document.querySelectorAll('img[loading="lazy"]').forEach(img => {
    img.addEventListener('error', function () {
      this.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"%3E%3Crect fill="%23f1f5f9" width="400" height="300"/%3E%3Ctext fill="%2394a3b8" font-family="sans-serif" font-size="16" x="50%25" y="50%25" text-anchor="middle" dy=".3em"%3EGambar tidak tersedia%3C/text%3E%3C/svg%3E';
      this.style.objectFit = 'contain';
    });
  });

});
