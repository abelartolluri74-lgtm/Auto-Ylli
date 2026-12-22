document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.querySelector('.topbar')?.classList.toggle('menu-open'));
document.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{const t=document.querySelector(a.getAttribute('href'));if(t){e.preventDefault();t.scrollIntoView({behavior:'smooth'});document.querySelector('.topbar')?.classList.remove('menu-open')}}));

// Lightweight 3D tilt/parallax: works without a WebGL dependency.
if (!matchMedia('(prefers-reduced-motion: reduce)').matches && matchMedia('(pointer: fine)').matches) {
  document.querySelectorAll('.car-card, .overview-card, .request-card, .detail-photo, .hero-art').forEach((card) => {
    card.classList.add('tilt-3d');
    card.addEventListener('pointermove', (event) => {
      const box = card.getBoundingClientRect();
      const x = (event.clientX - box.left) / box.width;
      const y = (event.clientY - box.top) / box.height;
      card.style.setProperty('--tilt-y', `${(x - .5) * 7}deg`);
      card.style.setProperty('--tilt-x', `${(.5 - y) * 6}deg`);
      card.style.setProperty('--shine-x', `${x * 100}%`);
      card.style.setProperty('--shine-y', `${y * 100}%`);
    });
    card.addEventListener('pointerleave', () => {
      card.style.setProperty('--tilt-y', '0deg');
      card.style.setProperty('--tilt-x', '0deg');
    });
  });

  document.querySelectorAll('.hero-car, .auth-visual-image').forEach((image) => {
    image.addEventListener('pointermove', (event) => {
      const box = image.getBoundingClientRect();
      const x = (event.clientX - box.left) / box.width - .5;
      const y = (event.clientY - box.top) / box.height - .5;
      image.style.setProperty('--parallax-x', `${x * 12}px`);
      image.style.setProperty('--parallax-y', `${y * 9}px`);
    });
    image.addEventListener('pointerleave', () => {
      image.style.setProperty('--parallax-x', '0px');
      image.style.setProperty('--parallax-y', '0px');
    });
  });
}
