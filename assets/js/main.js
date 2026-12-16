document.documentElement.classList.add('js');

const header = document.querySelector('[data-header]');
const navToggle = document.querySelector('[data-nav-toggle]');
const navMenu = document.querySelector('[data-nav-menu]');
const navLinks = document.querySelectorAll('.nav-menu a');
const dropdown = document.querySelector('[data-dropdown]');
const dropdownToggle = document.querySelector('[data-dropdown-toggle]');
const revealItems = document.querySelectorAll('.reveal');
const carousels = document.querySelectorAll('[data-carousel]');

let scrollTicking = false;

function setHeaderState() {
  header?.classList.toggle('is-scrolled', window.scrollY > 20);
}

function syncMobileMenuState(forceState) {
  const isOpen = typeof forceState === 'boolean' ? forceState : Boolean(navMenu?.classList.contains('is-open'));
  navMenu?.classList.toggle('is-open', isOpen);
  header?.classList.toggle('has-menu-open', isOpen);
  document.body?.classList.toggle('has-nav-open', isOpen);
  navToggle?.setAttribute('aria-expanded', String(isOpen));
  navToggle?.setAttribute('aria-label', isOpen ? 'Cerrar menu de navegacion' : 'Abrir menu de navegacion');
  if (!isOpen) closeDropdown();
}

navToggle?.addEventListener('click', () => {
  const isOpen = navMenu.classList.toggle('is-open');
  navToggle.setAttribute('aria-expanded', String(isOpen));
  navToggle.setAttribute('aria-label', isOpen ? 'Cerrar menú de navegación' : 'Abrir menú de navegación');
  if (!isOpen) closeDropdown();
});

navLinks.forEach((link) => {
  link.addEventListener('click', () => {
    navMenu.classList.remove('is-open');
    navToggle?.setAttribute('aria-expanded', 'false');
    navToggle?.setAttribute('aria-label', 'Abrir menú de navegación');
    closeDropdown();
  });
});

function closeDropdown() {
  dropdown?.classList.remove('is-open');
  dropdownToggle?.setAttribute('aria-expanded', 'false');
}

dropdownToggle?.addEventListener('click', (event) => {
  event.stopPropagation();
  const isOpen = dropdown.classList.toggle('is-open');
  dropdownToggle.setAttribute('aria-expanded', String(isOpen));
});

document.addEventListener('click', (event) => {
  if (!dropdown?.contains(event.target)) closeDropdown();
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') closeDropdown();
});

navToggle?.addEventListener('click', () => requestAnimationFrame(() => syncMobileMenuState()));

navLinks.forEach((link) => {
  link.addEventListener('click', () => syncMobileMenuState(false));
});

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') syncMobileMenuState(false);
});

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add('is-visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.16 });

revealItems.forEach((item) => revealObserver.observe(item));

carousels.forEach((carousel) => {
  const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
  const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
  const prev = carousel.querySelector('[data-carousel-prev]');
  const next = carousel.querySelector('[data-carousel-next]');
  let current = 0;

  function loadSlide(slide) {
    const image = slide?.querySelector('img[data-src]');
    if (image) {
      if (image.dataset.srcset) {
        image.srcset = image.dataset.srcset;
        image.removeAttribute('data-srcset');
      }
      image.src = image.dataset.src;
      image.removeAttribute('data-src');
    }

    if (slide?.dataset.bg && !slide.style.getPropertyValue('--slide-image')) {
      slide.style.setProperty('--slide-image', `url('${slide.dataset.bg}')`);
    }

    if (slide?.dataset.bgMobile && !slide.style.getPropertyValue('--slide-image-mobile')) {
      slide.style.setProperty('--slide-image-mobile', `url('${slide.dataset.bgMobile}')`);
    }
  }

  function showSlide(index) {
    if (!slides.length) return;
    current = (index + slides.length) % slides.length;
    loadSlide(slides[current]);
    slides.forEach((slide, slideIndex) => {
      const isActive = slideIndex === current;
      slide.classList.toggle('is-active', isActive);
      slide.setAttribute('aria-hidden', String(!isActive));
    });
    dots.forEach((dot, dotIndex) => {
      const isActive = dotIndex === current;
      dot.classList.toggle('is-active', isActive);
      dot.setAttribute('aria-current', String(isActive));
    });
  }

  loadSlide(slides[current]);
  prev?.addEventListener('click', () => showSlide(current - 1));
  next?.addEventListener('click', () => showSlide(current + 1));
  dots.forEach((dot) => {
    dot.addEventListener('click', () => showSlide(Number(dot.dataset.carouselDot || 0)));
  });
  carousel.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') showSlide(current - 1);
    if (event.key === 'ArrowRight') showSlide(current + 1);
  });
});

window.addEventListener('scroll', () => {
  if (scrollTicking) return;
  scrollTicking = true;
  requestAnimationFrame(() => {
    setHeaderState();
    scrollTicking = false;
  });
}, { passive: true });
setHeaderState();

document.querySelectorAll('[data-contact-form]').forEach((form) => {
  form.addEventListener('submit', () => {
    if (!form.checkValidity()) return;
    const button = form.querySelector('[type="submit"]');
    if (!(button instanceof HTMLButtonElement)) return;
    const buttonLabel = button.querySelector('span');
    button.disabled = true;
    button.classList.add('is-submitting');
    button.setAttribute('aria-busy', 'true');
    if (buttonLabel) buttonLabel.textContent = 'Enviando solicitud...';
  });
});

const quotePhoneField = document.querySelector('[data-quote-phone]');
if (quotePhoneField instanceof HTMLInputElement) {
  const validateQuotePhone = () => {
    quotePhoneField.value = quotePhoneField.value.replace(/\D/g, '').slice(0, 10);
    quotePhoneField.setCustomValidity(
      quotePhoneField.value.length === 10 ? '' : 'Ingresa exactamente 10 dígitos.'
    );
  };
  quotePhoneField.addEventListener('input', validateQuotePhone);
  quotePhoneField.addEventListener('blur', validateQuotePhone);
}

const mailLinks = document.querySelectorAll('[data-mail-link]');
const likelyTouchDevice = window.matchMedia('(hover: none), (pointer: coarse)').matches;

mailLinks.forEach((link) => {
  const webmailHref = link.dataset.webmailHref;
  if (!likelyTouchDevice && webmailHref) {
    link.href = webmailHref;
    link.target = '_blank';
    link.rel = 'noopener noreferrer';
  }
});
