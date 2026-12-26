// Kortene i toppseksjonen (template-parts/hero-ring.php). Lastes bare når ringen er slått på.
document.addEventListener('DOMContentLoaded', function () {
  var hero = document.querySelector('.hero--ring');
  if (!hero) return;
  var ring = hero.querySelector('.kort-ring');
  var knapp = hero.querySelector('.ring-pause');
  var kort = Array.prototype.slice.call(ring.querySelectorAll('.kort'));
  if (!kort.length) return;

  var STEG = 360 / kort.length;  // grader mellom kortene
  var BITER = 9;                 // felt per kort
  var GRADER = 4;                // grader per felt, må stemme med .kort-bit i style.css
  var OMLOP = 60000;             // millisekunder per runde
  var rolig = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var smal = window.matchMedia('(max-width: 640px)');

  // Hvert kort deles i smale felt som følger sirkelen. Kopiene er skjult for skjermlesere,
  // derfor får lenken navnet sitt fra aria-label.
  kort.forEach(function (k, n) {
    var flate = k.querySelector('.kort-flate');
    k.setAttribute('aria-label', flate.textContent.trim().replace(/\s+/g, ' '));
    var boks = document.createElement('span');
    boks.className = 'kort-bue';
    boks.setAttribute('aria-hidden', 'true');
    for (var i = 0; i < BITER; i++) {
      var bit = document.createElement('span');
      var forside = document.createElement('span');
      var bakside = document.createElement('span');
      bit.className = 'kort-bit';
      forside.className = 'kort-forside';
      bakside.className = 'kort-bakside';
      bit.style.setProperty('--v', n * STEG + (i - (BITER - 1) / 2) * GRADER);
      forside.style.setProperty('--i', i);
      forside.appendChild(flate.cloneNode(true));
      bit.appendChild(forside);
      bit.appendChild(bakside);
      boks.appendChild(bit);
    }
    k.appendChild(boks);
  });

  var vinkel = 22, mal = null, stoppet = rolig, peker = false, synlig = true, forrige = 0, ramme = null;

  function tegn() { ring.style.setProperty('--vinkel', vinkel.toFixed(3) + 'deg'); }

  function trengs() { return synlig && !smal.matches && (mal !== null || (!stoppet && !peker)); }

  function steg(tid) {
    ramme = null;
    if (!trengs()) { forrige = 0; return; }
    var dt = forrige ? Math.min(tid - forrige, 50) : 16;
    forrige = tid;
    if (mal !== null) {
      var rest = mal - vinkel;
      if (rolig || Math.abs(rest) < 0.05) { vinkel = mal; tegn(); forrige = 0; return; }
      vinkel += rest * Math.min(1, dt / 160);
    } else {
      vinkel = (vinkel - dt * 360 / OMLOP) % 360;
    }
    tegn();
    start();
  }

  // Ingen animasjonsløkke når ringen står stille, er utenfor skjermen eller vises som rad
  function start() {
    if (!trengs()) { forrige = 0; return; }
    if (ramme === null) ramme = requestAnimationFrame(steg);
  }

  function merk() {
    hero.classList.toggle('stille', stoppet);
    knapp.querySelector('.ring-pause-tekst').textContent = stoppet ? 'Start bevegelsen' : 'Stopp bevegelsen';
  }

  knapp.addEventListener('click', function () { stoppet = !stoppet; merk(); start(); });

  ring.addEventListener('pointerover', function (e) { if (e.pointerType === 'mouse') peker = true; });
  ring.addEventListener('pointerout', function () { peker = false; start(); });

  // Tastatur: kortet som får fokus, dreies fram
  kort.forEach(function (k, n) {
    k.addEventListener('focus', function () {
      if (!k.matches(':focus-visible')) return;
      mal = vinkel + (((-n * STEG - vinkel) % 360 + 540) % 360 + 360) % 360 - 180;
      start();
    });
    k.addEventListener('blur', function () { mal = null; start(); });
  });

  if (smal.addEventListener) smal.addEventListener('change', start);
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (e) { synlig = e[0].isIntersecting; start(); }).observe(hero);
  }

  tegn();
  merk();
  start();
});
