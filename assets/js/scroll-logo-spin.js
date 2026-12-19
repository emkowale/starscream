(() => {
  'use strict';

  const settings = window.StarscreamScrollLogoSpin;
  if (!settings || !settings.target || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  let face;
  try {
    face = document.querySelector(settings.target);
  } catch (_) {
    return;
  }
  if (!face || face.tagName !== 'IMG') return;

  let wrapper = null;
  if (settings.wrapper) {
    try {
      wrapper = document.querySelector(settings.wrapper);
    } catch (_) {
      return;
    }
  }
  wrapper = wrapper || face.closest('section');
  if (!wrapper || !wrapper.parentNode) return;

  const source = face.currentSrc || face.src;
  const parent = face.parentNode;
  const scene = document.createElement('span');
  const rotor = document.createElement('span');
  scene.className = 'starscream-spin__scene';
  rotor.className = 'starscream-spin__rotor';
  scene.appendChild(rotor);

  const parentWidth = Math.max(1, parent.getBoundingClientRect().width);
  const widthRatio = face.getBoundingClientRect().width / parentWidth;
  parent.insertBefore(scene, face);

  const layer = (className, transform) => {
    const copy = document.createElement('img');
    copy.src = source;
    copy.alt = '';
    copy.setAttribute('aria-hidden', 'true');
    copy.className = className;
    copy.style.transform = transform;
    rotor.appendChild(copy);
  };

  for (let depth = -6; depth <= 6; depth += 2) {
    layer('starscream-spin__edge', 'translateZ(' + depth + 'px)');
  }

  face.classList.add('starscream-spin__face');
  rotor.appendChild(face);
  layer('starscream-spin__back', 'rotateY(180deg) translateZ(8px)');

  const runway = document.createElement('div');
  runway.className = 'starscream-spin__runway';
  const spacer = document.createElement('div');
  spacer.className = 'starscream-spin__spacer';
  spacer.setAttribute('aria-hidden', 'true');
  wrapper.parentNode.insertBefore(runway, wrapper);
  runway.append(wrapper, spacer);

  const distance = Number(settings.distance) || 480;
  let start = 0;
  let pending = false;
  let lastAngle = null;

  function sizeScene() {
    scene.style.width = Math.max(1, parent.getBoundingClientRect().width * widthRatio) + 'px';
  }

  function render() {
    pending = false;
    const progress = Math.max(0, Math.min(1, (scrollY - start) / distance));
    const angle = Math.round(progress * 3600) / 10;
    if (angle !== lastAngle) {
      rotor.style.setProperty('--starscream-spin-angle', angle + 'deg');
      lastAngle = angle;
    }
  }

  function schedule() {
    if (!pending) {
      pending = true;
      requestAnimationFrame(render);
    }
  }

  function measure() {
    sizeScene();
    runway.classList.toggle('starscream-spin__pinned', wrapper.offsetHeight <= innerHeight);
    start = runway.getBoundingClientRect().top + scrollY;
    schedule();
  }

  addEventListener('scroll', schedule, {passive: true});
  addEventListener('resize', measure, {passive: true});

  if ('ResizeObserver' in window) {
    new ResizeObserver(measure).observe(parent);
  }

  measure();
})();
