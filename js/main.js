// ============================================
// MAIN.JS — JavaScript principal
// ============================================

// ---- Menú móvil ----
function toggleMenu() {
    const links = document.querySelector('.nav-links');
    links.classList.toggle('open');
}

// ---- Cerrar menú al hacer clic en un enlace ----
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
        document.querySelector('.nav-links').classList.remove('open');
    });
});

// ---- Efecto scroll en nav ----
window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    if (window.scrollY > 60) {
        nav.style.padding = '0.6rem 4rem';
        nav.style.background = 'rgba(43, 26, 14, 0.98)';
    } else {
        nav.style.padding = '';
        nav.style.background = '';
    }
});

// ---- Animación de aparición al hacer scroll ----
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, { threshold: 0.12 });

document.querySelectorAll('.card, .testi-card, .feature').forEach(el => {
    el.style.opacity    = '0';
    el.style.transform  = 'translateY(24px)';
    el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    observer.observe(el);
});
