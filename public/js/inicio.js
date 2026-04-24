function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebar-overlay');
  sidebar.classList.toggle('open');
  overlay.classList.toggle('active');
}

document.querySelectorAll('.slider').forEach(slider => {
  const slides = slider.querySelector('.slides');
  const total = slides.children.length;
  let current = 0;
  let autoplayTimer;

  // Crear puntos indicadores
  const dotsContainer = slider.querySelector('.slider-dots');
  for (let i = 0; i < total; i++) {
    const dot = document.createElement('button');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => goTo(i));
    dotsContainer.appendChild(dot);
  }

  function goTo(index) {
    current = (index + total) % total;
    slides.style.transform = `translateX(-${current * 100}%)`;
    dotsContainer.querySelectorAll('.dot').forEach((d, i) => {
      d.classList.toggle('active', i === current);
    });
  }

  function next() { goTo(current + 1); }
  function prev() { goTo(current - 1); }

  // Autoplay
  function startAutoplay() {
    autoplayTimer = setInterval(next, 5000);
  }
  function stopAutoplay() {
    clearInterval(autoplayTimer);
  }

  slider.querySelector('.next').addEventListener('click', () => {
    next();
    stopAutoplay();
    startAutoplay(); // reinicia el timer al hacer clic
  });

  slider.querySelector('.prev').addEventListener('click', () => {
    prev();
    stopAutoplay();
    startAutoplay();
  });

  // Pausa al pasar el mouse
  slider.addEventListener('mouseenter', stopAutoplay);
  slider.addEventListener('mouseleave', startAutoplay);

  startAutoplay();
});
    
// Función para inicializar todos los sliders
function inicializarSlider(contenedor) {
  const slidesContainer = contenedor.querySelector('.slides');
  const slides = contenedor.querySelectorAll('.slide');
  const prevBtn = contenedor.querySelector('.prev');
  const nextBtn = contenedor.querySelector('.next');
  const dotsContainer = contenedor.querySelector('.slider-dots');
  
  if (slides.length === 0) return;
  
  let currentIndex = 0;
  const totalSlides = slides.length;
  
  // Crear dots
  dotsContainer.innerHTML = '';
  for (let i = 0; i < totalSlides; i++) {
    const dot = document.createElement('button');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => goToSlide(i));
    dotsContainer.appendChild(dot);
  }
  
  const dots = dotsContainer.querySelectorAll('.dot');
  
  function updateSlider() {
    slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
    dots.forEach((dot, index) => {
      dot.classList.toggle('active', index === currentIndex);
    });
  }
  
  function goToSlide(index) {
    currentIndex = (index + totalSlides) % totalSlides;
    updateSlider();
  }
  
  function nextSlide() {
    goToSlide(currentIndex + 1);
  }
  
  function prevSlide() {
    goToSlide(currentIndex - 1);
  }
  
  // Event listeners
  prevBtn.addEventListener('click', prevSlide);
  nextBtn.addEventListener('click', nextSlide);
  
  // Auto-play opcional (cambia cada 5 segundos)
  let autoPlayInterval = setInterval(nextSlide, 5000);
  
  // Pausar auto-play al hacer hover
  contenedor.addEventListener('mouseenter', () => {
    clearInterval(autoPlayInterval);
  });
  
  contenedor.addEventListener('mouseleave', () => {
    autoPlayInterval = setInterval(nextSlide, 5000);
  });
  
  updateSlider();
}

// Inicializar todos los sliders cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
  // Slider de programas
  const progSlider = document.querySelector('.prog .slider');
  if (progSlider) inicializarSlider(progSlider);
  
  // Slider de convocatorias
  const convSlider = document.querySelector('.convocatorias .slider');
  if (convSlider) inicializarSlider(convSlider);
  
  // Slider de noticias (nuevo)
  const noticiasSlider = document.querySelector('.noticias .slider');
  if (noticiasSlider) inicializarSlider(noticiasSlider);
});


// ===== DROPDOWN LIQUID GLASS =====
class DropdownManager {
  constructor() {
    this.dropdowns = [];
    this.init();
  }

  init() {
    // Seleccionar todos los dropdowns
    document.querySelectorAll('[data-dropdown]').forEach((dropdown, index) => {
      const trigger = dropdown.querySelector('.dropdown-trigger');
      if (!trigger) return;

      const dropdownObj = {
        element: dropdown,
        trigger: trigger,
        isOpen: false,
        index: index
      };

      this.dropdowns.push(dropdownObj);

      // Evento click en el trigger
      trigger.addEventListener('click', (e) => {
        e.stopPropagation();
        this.toggleDropdown(dropdownObj);
      });
    });

    // Cerrar dropdowns al hacer click fuera
    document.addEventListener('click', (e) => {
      if (!e.target.closest('[data-dropdown]')) {
        this.closeAll();
      }
    });

    // Cerrar con tecla ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        this.closeAll();
      }
    });
  }

  toggleDropdown(dropdownObj) {
    if (dropdownObj.isOpen) {
      this.closeDropdown(dropdownObj);
    } else {
      this.closeAll();
      this.openDropdown(dropdownObj);
    }
  }

  openDropdown(dropdownObj) {
    dropdownObj.element.classList.add('active');
    dropdownObj.isOpen = true;
  }

  closeDropdown(dropdownObj) {
    dropdownObj.element.classList.remove('active');
    dropdownObj.isOpen = false;
  }

  closeAll() {
    this.dropdowns.forEach(dropdown => {
      this.closeDropdown(dropdown);
    });
  }
}

// Inicializar dropdowns cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', () => {
  new DropdownManager();
});