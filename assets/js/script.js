// ==== SCRIPT FRONTEND DESA ====

// Animasi saat scroll (fade-in)
window.addEventListener('scroll', () => {
  const elements = document.querySelectorAll('.news-card');
  elements.forEach(el => {
    const rect = el.getBoundingClientRect();
    if (rect.top < window.innerHeight - 100) {
      el.classList.add('fade-in');
    }
  });
});

// Efek transisi
document.addEventListener('DOMContentLoaded', () => {
  document.body.style.opacity = 0;
  setTimeout(() => {
    document.body.style.transition = 'opacity 0.8s';
    document.body.style.opacity = 1;
  }, 100);
});
