(() => {
  const stages = document.querySelectorAll('[data-car3d]');
  stages.forEach((stage) => {
    const model = stage.querySelector('.car3d-model');
    if (!model) return;
    let yaw = -23, pitch = -9;
    const baseZoom = stage.classList.contains('hero-3d-stage')
      ? (window.innerWidth <= 700 ? .66 : .9)
      : (window.innerWidth <= 420 ? .63 : window.innerWidth <= 700 ? .76 : 1);
    let zoom = baseZoom;
    let drag = false, previousX = 0, previousY = 0;
    const paintBody = stage.querySelector('.car3d-body');
    paintBody?.style.setProperty('--car-paint', stage.dataset.paint || '#202226');

    const draw = () => { model.style.transform = `translate(-50%, -50%) rotateX(${pitch}deg) rotateY(${yaw}deg) scale(${zoom})`; };
    draw();

    stage.addEventListener('pointerdown', (event) => {
      if (event.target.closest('button')) return;
      drag = true; previousX = event.clientX; previousY = event.clientY;
      stage.classList.add('is-dragging'); stage.setPointerCapture(event.pointerId);
    });
    stage.addEventListener('pointermove', (event) => {
      if (!drag) return;
      yaw += (event.clientX - previousX) * .62;
      pitch = Math.max(-25, Math.min(9, pitch - (event.clientY - previousY) * .22));
      previousX = event.clientX; previousY = event.clientY; draw();
    });
    const stopDrag = () => { drag = false; stage.classList.remove('is-dragging'); };
    stage.addEventListener('pointerup', stopDrag);
    stage.addEventListener('pointercancel', stopDrag);
    stage.addEventListener('wheel', (event) => {
      event.preventDefault(); zoom = Math.max(.65, Math.min(1.35, zoom - Math.sign(event.deltaY) * .07)); draw();
    }, { passive: false });

    stage.querySelector('[data-reset-view]')?.addEventListener('click', () => { yaw = -23; pitch = -9; zoom = baseZoom; draw(); });
    stage.querySelectorAll('[data-paint]').forEach((button) => {
      button.addEventListener('click', () => {
        const paint = button.dataset.paint;
        paintBody?.style.setProperty('--car-paint', paint);
        stage.querySelectorAll('.paint-swatch').forEach((swatch) => swatch.classList.toggle('selected', swatch === button));
        const label = stage.querySelector('[data-color-label]');
        if (label) label.textContent = button.dataset.name;
        stage.dataset.colorName = button.dataset.name || stage.dataset.colorName;
      });
    });
    stage.querySelector('[data-photo-toggle]')?.addEventListener('click', () => {
      const showcase = stage.closest('.vehicle-showcase');
      const photo = showcase?.querySelector('[data-reference-photo]');
      const showPhoto = !stage.classList.contains('show-photo');
      stage.classList.toggle('show-photo', showPhoto);
      if (photo) photo.classList.toggle('visible', showPhoto);
      const button = stage.querySelector('[data-photo-toggle]');
      if (button) button.textContent = showPhoto ? 'Kthehu te pamja 3D ↻' : 'Shiko foton ↗';
    });
  });
})();
