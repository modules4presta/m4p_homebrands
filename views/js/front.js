/*
 * m4p_homebrands
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 */
/**
 * Logo strips ([data-marquee] > track > identical sets) scroll left to right at the speed of data-speed
 * (pixels per second, 0 stands still); a set
 * narrower than the strip is repeated until the loop has no gap.
 * Mouse hover and keyboard focus ease the motion to a stop; focus also shifts the focused logo out of
 * the faded edge. Off-screen the strip does not animate; with reduced motion it stands still and
 * scrolls by hand. Loaded deferred in the head, so a theme that delays bottom scripts does not hold it.
 */
(function () {
  'use strict';

  var DEFAULT_SPEED_PX_S = 36;
  var EASE_S = 0.28;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function init(root) {
    var track = root.firstElementChild;
    var set = track && track.firstElementChild;
    if (!set) { return; }
    var speed = root.hasAttribute('data-speed') ? parseFloat(root.getAttribute('data-speed')) || 0 : DEFAULT_SPEED_PX_S;
    if (reduce || speed <= 0) { root.classList.add('is-static'); return; }

    var x = 0;
    var velocity = speed;
    var last = 0;
    var raf = 0;
    var hold = false;
    var visible = false;

    function width() { return set.getBoundingClientRect().width; }
    function fill() {
      var sets = 1 + Math.ceil(root.clientWidth / Math.max(width(), 1));
      while (track.children.length < sets) { track.appendChild(track.lastElementChild.cloneNode(true)); }
    }
    function draw() { track.style.transform = 'translate3d(' + (x - width()) + 'px,0,0)'; }

    function frame(time) {
      var dt = Math.min((time - (last || time)) / 1000, 0.05);
      last = time;
      velocity += ((hold ? 0 : speed) - velocity) * (1 - Math.exp(-dt / EASE_S));
      x += velocity * dt;
      if (!hold) { x %= width(); }
      fill();
      draw();
      raf = visible ? window.requestAnimationFrame(frame) : 0;
    }

    function run() {
      if (visible && !raf) { last = 0; raf = window.requestAnimationFrame(frame); }
    }

    new IntersectionObserver(function (entries) { visible = entries[0].isIntersecting; run(); }).observe(root);
    root.addEventListener('pointerenter', function (event) { if (event.pointerType === 'mouse') { hold = true; } });
    root.addEventListener('pointerleave', function () { hold = root.contains(document.activeElement); });
    root.addEventListener('focusin', function (event) {
      hold = true;
      var item = event.target.getBoundingClientRect();
      var box = root.getBoundingClientRect();
      var fade = parseFloat(getComputedStyle(root).getPropertyValue('--marquee-fade')) || 0;
      if (item.left < box.left + fade) { x += box.left + fade - item.left; }
      if (item.right > box.right - fade) { x -= item.right - box.right + fade; }
      if (x < 0) { x += width(); }
      draw();
    });
    root.addEventListener('focusout', function (event) {
      if (!root.contains(event.relatedTarget)) { hold = root.matches(':hover'); }
    });
    draw();
  }

  var roots = document.querySelectorAll('.m4p-brands [data-marquee]');
  for (var i = 0; i < roots.length; i++) { init(roots[i]); }
})();
