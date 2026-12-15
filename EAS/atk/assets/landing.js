document.body.classList.add('js');
const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

const nav = document.getElementById('nav'), toTopBtn = document.getElementById('toTop');
const links = [...document.querySelectorAll('.lp-nav .nav-link')];
const secs = links.map(a => document.querySelector(a.getAttribute('href')));
const onScroll = () => {
  nav.classList.toggle('scrolled', scrollY > 30);
  toTopBtn.classList.toggle('show', scrollY > 600);
  let cur = 0; secs.forEach((s, i) => { if (s && s.getBoundingClientRect().top < innerHeight * .4) cur = i; });
  links.forEach((a, i) => a.classList.toggle('active', i === cur && scrollY > 30));
};
addEventListener('scroll', onScroll, {passive: true}); onScroll();
toTopBtn.addEventListener('click', () => scrollTo({top: 0, behavior: reduce ? 'auto' : 'smooth'}));
document.querySelectorAll('.lp-nav .nav-link').forEach(a => a.addEventListener('click', () => {
  const c = document.getElementById('nv'); if (c.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(c).hide();
}));

const count = el => {
  const to = +el.dataset.count, t0 = performance.now(), d = 1400;
  if (reduce) { el.textContent = to.toLocaleString('id-ID'); return; }
  const f = t => { const p = Math.min(1, (t - t0) / d); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID'); if (p < 1) requestAnimationFrame(f); };
  requestAnimationFrame(f);
};

const io = new IntersectionObserver(es => es.forEach(en => {
  if (!en.isIntersecting) return;
  const el = en.target; el.classList.add('in');
  el.querySelectorAll('[data-count]').forEach(count); if (el.dataset.count) count(el);
  el.querySelectorAll('[data-w]').forEach(b => b.style.width = b.dataset.w + '%');
  io.unobserve(el);
}), {threshold: .18});
document.querySelectorAll('.reveal').forEach(el => io.observe(el));

setTimeout(() => {
  document.querySelectorAll('#mock [data-count]').forEach(count);
  document.querySelectorAll('#mock [data-w]').forEach(b => b.style.width = b.dataset.w + '%');
}, 500);
const mock = document.getElementById('mock');
if (mock && !reduce && matchMedia('(hover:hover) and (min-width:992px)').matches) {
  const hero = document.getElementById('beranda');
  hero.addEventListener('mousemove', e => {
    const x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
    mock.style.transform = `perspective(1200px) rotateY(${-9 + x * 10}deg) rotateX(${4 - y * 8}deg)`;
  });
  hero.addEventListener('mouseleave', () => mock.style.transform = '');
}

if (!reduce && matchMedia('(hover:hover)').matches) document.querySelectorAll('.tilt').forEach(c => {
  c.addEventListener('mousemove', e => { const r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
    c.style.transform = `perspective(700px) rotateX(${-y * 7}deg) rotateY(${x * 7}deg) translateY(-6px)`; });
  c.addEventListener('mouseleave', () => c.style.transform = '');
});
